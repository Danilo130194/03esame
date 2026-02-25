<?php
/**
 * Importer semplice per lavori da file JSON.
 * - Permette l’upload di un file JSON oppure l’incollamento del JSON tramite form
 * - Crea automaticamente le categorie mancanti
 * - Inserisce i lavori nel database evitando duplicati basati sullo slug
 *
 * Utilizzo:
 * Aprire il file nel browser e caricare un file JSON
 */

// Include il file di configurazione del database (connessione PDO)
require_once __DIR__ . '/../../config/database.php';

// Gestione della richiesta HTTP
// Se la richiesta è POST, si tenta di leggere il JSON inviato
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Caso 1: file JSON caricato tramite input file
    if (!empty($_FILES['jsonfile']) && is_uploaded_file($_FILES['jsonfile']['tmp_name'])) {
        // Legge il contenuto del file JSON
        $content = file_get_contents($_FILES['jsonfile']['tmp_name']);

    // Caso 2: JSON incollato manualmente nel textarea
    } elseif (!empty($_POST['jsontext'])) {
        $content = $_POST['jsontext'];

    // Nessun JSON fornito
    } else {
        die('Nessun JSON ricevuto. Utilizza il form per caricare un file.');
    }

    // Decodifica del JSON in array associativo
    $data = json_decode($content, true);

    // Verifica che il JSON sia valido
    if (!is_array($data)) {
        die('JSON non valido o vuoto');
    }

} else {
    // Se non è una POST, viene mostrato il form HTML per l’upload
    ?><!doctype html>
    <html lang="it">
    <head><meta charset="utf-8"><title>Import JSON</title></head>
    <body>
    <h1>Importa file JSON</h1>
    <form method="post" enctype="multipart/form-data">
        <p>
            Carica un file JSON con i lavori:
            <input type="file" name="jsonfile" accept="application/json">
        </p>
        <p>Oppure incolla il JSON nel campo sottostante:</p>
        <p>
            <textarea name="jsontext" rows="10" cols="80"></textarea>
        </p>
        <p><button type="submit">Importa</button></p>
    </form>
    </body>
    </html>
    <?php
    // Interrompe l’esecuzione dopo aver mostrato il form
    exit;
}

// Funzione per generare uno slug URL-safe da una stringa
function make_slug($str)
{
    // Converte in minuscolo, rimuove caratteri non validi e li sostituisce con "-"
    $slug = preg_replace('/[^A-Za-z0-9-]+/', '-', strtolower(trim($str)));

    // Rimuove eventuali "-" iniziali o finali
    $slug = trim($slug, '-');

    // Fallback nel caso lo slug risulti vuoto
    if ($slug === '') $slug = 'item';

    return $slug;
}

// Array per raccogliere i risultati dell’import
$results = [
    'inserted' => [], // lavori inseriti correttamente
    'skipped'  => [], // lavori saltati (duplicati)
    'errors'   => []  // errori riscontrati
];

try {
    // Avvia una transazione per garantire coerenza dei dati
    $pdo->beginTransaction();

    // Prepared statement per la ricerca delle categorie
    $stmtFindCategory = $pdo->prepare(
        'SELECT id FROM categories WHERE slug = ? LIMIT 1'
    );

    // Prepared statement per l’inserimento delle categorie
    $stmtInsertCategory = $pdo->prepare(
        'INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)'
    );

    // Prepared statement per la ricerca dei lavori
    $stmtFindWork = $pdo->prepare(
        'SELECT id FROM works WHERE slug = ? LIMIT 1'
    );

    // Prepared statement per l’inserimento dei lavori
    $stmtInsertWork = $pdo->prepare(
        'INSERT INTO works (category_id, title, slug, description, image, client, work_date)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );

    // Ciclo su ogni elemento del JSON
    foreach ($data as $item) {

        // Estrazione e normalizzazione dei campi
        $title        = trim($item['title'] ?? '');
        $categoryName = trim($item['category'] ?? 'Uncategorized');
        $description  = trim($item['description'] ?? '');
        $image        = trim($item['image'] ?? '');
        $client       = trim($item['client'] ?? '');
        $year         = trim($item['year'] ?? '');

        // Se manca il titolo, il record viene ignorato
        if ($title === '') {
            $results['errors'][] = "Voce senza titolo saltata";
            continue;
        }

        // ---- GESTIONE CATEGORIA ----
        // Genera lo slug della categoria
        $categorySlug = make_slug($categoryName);

        // Cerca la categoria nel database
        $stmtFindCategory->execute([$categorySlug]);
        $cat = $stmtFindCategory->fetch();

        // Se la categoria esiste, recupera l’ID
        if ($cat) {
            $categoryId = $cat['id'];

        // Altrimenti crea una nuova categoria
        } else {
            $stmtInsertCategory->execute([
                $categoryName,
                $categorySlug,
                'Import da JSON'
            ]);
            $categoryId = $pdo->lastInsertId();
        }

        // ---- GESTIONE SLUG DEL LAVORO ----
        // Genera lo slug base dal titolo
        $baseSlug = make_slug($title);
        $slug = $baseSlug;
        $counter = 1;

        // Garantisce l’unicità dello slug nel database
        while (true) {
            $stmtFindWork->execute([$slug]);
            if (!$stmtFindWork->fetch()) break;
            $slug = $baseSlug . '-' . $counter++;
        }

        // ---- DATA DEL LAVORO ----
        // Se l’anno è valido, imposta la data al 1° gennaio di quell’anno
        $work_date = null;
        if (preg_match('/^\d{4}$/', $year)) {
            $work_date = $year . '-01-01';
        }

        // Controllo finale per evitare duplicati
        $stmtFindWork->execute([$slug]);
        if ($stmtFindWork->fetch()) {
            $results['skipped'][] = $title . " (slug: $slug) - già presente";
            continue;
        }

        // Inserimento del lavoro nel database
        $stmtInsertWork->execute([
            $categoryId,
            $title,
            $slug,
            $description,
            $image,
            $client,
            $work_date
        ]);

        // Salvataggio dei dati inseriti per il riepilogo
        $insertedId = $pdo->lastInsertId();
        $results['inserted'][] = [
            'id'          => $insertedId,
            'title'       => $title,
            'slug'        => $slug,
            'category_id' => $categoryId
        ];
    }

    // Conferma la transazione
    $pdo->commit();

} catch (Exception $e) {
    // Annulla la transazione in caso di errore
    $pdo->rollBack();
    $results['errors'][] = $e->getMessage();
}

// Output HTML di riepilogo dei risultati
?><!doctype html>
<html lang="it">
<head>
<meta charset="utf-8">
<title>Import Portfolio Works</title>
<style>
    /* Stile base della pagina */
    body {
        font-family: Arial, Helvetica, sans-serif;
        padding: 20px;
    }
</style>
</head>
<body>

<h1>Import Portfolio Works</h1>

<!-- Sezione errori -->
<?php if (!empty($results['errors'])): ?>
    <h2 style="color:darkred">Errori</h2>
    <ul>
    <?php foreach ($results['errors'] as $err): ?>
        <li><?php echo htmlspecialchars($err) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<!-- Sezione lavori inseriti -->
<h2 style="color:green">Inseriti</h2>
<ul>
<?php foreach ($results['inserted'] as $it): ?>
    <li>
        <?php echo htmlspecialchars($it['title']) ?>
        — id=<?php echo $it['id'] ?>
        — slug=<?php echo htmlspecialchars($it['slug']) ?>
    </li>
<?php endforeach; ?>
</ul>

<!-- Sezione lavori saltati -->
<h2>Saltati</h2>
<ul>
<?php foreach ($results['skipped'] as $s): ?>
    <li><?php echo htmlspecialchars($s) ?></li>
<?php endforeach; ?>
</ul>

<!-- Link di ritorno -->
<p><a href="index.php">Torna alla lista lavori (admin)</a></p>

</body>
</html>
