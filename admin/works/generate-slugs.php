<?php
/**
 * Script di utilità per generare automaticamente gli slug
 * per i lavori che non ne sono ancora provvisti.
 * Aggiorna la tabella works aggiungendo uno slug univoco per ogni record.
 */

// Include la configurazione del database
// Rende disponibile la connessione PDO tramite la variabile $pdo
require_once __DIR__ . '/../../config/database.php';

// Funzione per generare uno slug a partire da una stringa
// Converte in minuscolo, sostituisce i caratteri non validi con trattini
// e rimuove eventuali trattini iniziali o finali
function make_slug($str)
{
    $slug = preg_replace('/[^A-Za-z0-9-]+/', '-', strtolower(trim($str)));
    $slug = trim($slug, '-');

    // Se lo slug risulta vuoto, assegna un valore di fallback
    if ($slug === '') $slug = 'item';

    return $slug;
}

// Array per memorizzare i record aggiornati
$updated = [];

// Array per memorizzare i record saltati (già provvisti di slug)
$skipped = [];

try {
    // Recupera tutti i lavori dal database
    $stmt = $pdo->query("SELECT id, title, slug FROM works");
    $rows = $stmt->fetchAll();

    // Ciclo su tutti i lavori recuperati
    foreach ($rows as $row) {

        // Se il lavoro ha già uno slug, viene saltato
        if (!empty($row['slug'])) {
            $skipped[] = $row['id'];
            continue;
        }

        // Genera lo slug base partendo dal titolo del lavoro
        $base = make_slug($row['title']);
        $slug = $base;
        $counter = 1;

        // Ciclo per garantire l’unicità dello slug
        // Se lo slug esiste già, aggiunge un contatore incrementale
        while (true) {
            $s = $pdo->prepare('SELECT id FROM works WHERE slug = ? LIMIT 1');
            $s->execute([$slug]);

            // Se lo slug non esiste nel database, esce dal ciclo
            if (!$s->fetch()) break;

            // Altrimenti incrementa il contatore
            $slug = $base . '-' . $counter++;
        }

        // Aggiorna il record del lavoro con lo slug generato
        $u = $pdo->prepare('UPDATE works SET slug = ? WHERE id = ?');
        $u->execute([$slug, $row['id']]);

        // Salva i dati aggiornati per la visualizzazione finale
        $updated[] = ['id' => $row['id'], 'slug' => $slug];
    }
} catch (Exception $e) {
    // Gestione degli errori
    // In caso di eccezione interrompe lo script mostrando il messaggio
    die('Errore: ' . $e->getMessage());
}
?>
<!doctype html>
<html lang="it">
<head>
    <!-- Imposta la codifica dei caratteri -->
    <meta charset="utf-8">

    <!-- Titolo della pagina -->
    <title>Generate Slugs</title>
</head>
<body>

<!-- Titolo della pagina di utilità -->
<h1>Generate Slugs</h1>

<!-- Mostra il numero di record aggiornati -->
<p>Updated <?php echo count($updated) ?> rows.</p>

<!-- Elenco dei lavori aggiornati con relativo slug -->
<ul>
<?php
// Ciclo per stampare l’elenco degli slug generati
foreach ($updated as $u):
?>
    <li>
        <!-- ID e slug del lavoro, escapati per sicurezza -->
        <?php echo htmlspecialchars($u['id'] . ' → ' . $u['slug']) ?>
    </li>
<?php endforeach; ?>
</ul>

<!-- Mostra il numero di record saltati perché già provvisti di slug -->
<p>Skipped <?php echo count($skipped) ?> rows (already had slug).</p>

</body>
</html>
