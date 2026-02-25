<?php
// Questa pagina del portfolio lo mantenuta ma nel mio progetto lo indirizzata nella pagina work-detail.php,
// in questo modo ho una sola pagina e non doppia visualizzazione

// Include il file di configurazione del database (connessione PDO)
require_once 'config/database.php';

// Include il file contenente funzioni riutilizzabili (menu, footer, ecc.)
require_once __DIR__ . '/funzioni.php';


/*
 STEP 2
 Filtro per categoria (slug)
*/

// Recupera lo slug della categoria dall'URL (?category=...)
// Se non esiste assegna null
$categorySlug = $_GET['category'] ?? null;


// Se è presente uno slug di categoria, applica il filtro
if ($categorySlug) {

    // Query con filtro per categoria
    $stmt = $pdo->prepare("
        SELECT 
            works.id,
            works.titolo,
            works.slug,
            works.descrizione,
            works.immagine,
            categories.nome AS nome_categoria,
            categories.slug AS category_slug
        FROM works
        -- Collega la tabella works alla tabella categories
        JOIN categories ON works.category_id = categories.id
        
        -- Filtra per slug della categoria
        WHERE categories.slug = ?
        
        -- Ordina per data di creazione (più recenti prima)
        ORDER BY works.created_at DESC
    ");

    // Esegue la query passando lo slug in modo sicuro
    $stmt->execute([$categorySlug]);

} else {

    // Query senza filtro (mostra tutti i lavori)
    $stmt = $pdo->prepare("
        SELECT 
            works.id,
            works.titolo,
            works.slug,
            works.descrizione,
            works.immagine,
            categories.nome AS nome_categoria,
            categories.slug AS category_slug
        FROM works
        
        -- Join con categories
        JOIN categories ON works.category_id = categories.id
        
        -- Ordina per data (più recenti prima)
        ORDER BY works.created_at DESC
    ");

    // Esegue la query senza parametri
    $stmt->execute();
}

// Recupera tutti i risultati come array
$works = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    
    <!-- Responsive design -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Portfolio</title>
    
    <!-- Collegamento al file CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- Stampa il menu del sito -->
    <?php renderMenu(); ?>

    <section class="portfolio">
        <h2>Il Mio Portfolio</h2>

        <!-- Se non ci sono lavori -->
        <?php if (empty($works)): ?>
            <p>Nessun lavoro presente in questa categoria.</p>

        <!-- Se ci sono lavori -->
        <?php else: ?>
            <div class="works-grid">

                <!-- Ciclo su ogni lavoro -->
                <?php foreach ($works as $work): ?>
                    <article class="work-card">

                        <!-- Mostra immagine solo se esiste -->
                        <?php if (!empty($work['immagine'])): ?>
                            <img 
                                src="<?= htmlspecialchars($work['immagine']) ?>" 
                                alt="<?= htmlspecialchars($work['titolo']) ?>">
                        <?php endif; ?>

                        <!-- Titolo del lavoro -->
                        <h3><?= htmlspecialchars($work['titolo']) ?></h3>

                        <!-- Categoria -->
                        <p class="category">
                            <?= htmlspecialchars($work['nome_categoria']) ?>
                        </p>

                        <!-- Descrizione -->
                        <p>
                            <?= htmlspecialchars($work['descrizione']) ?>
                        </p>

                        <!-- Link alla pagina di dettaglio -->
                        <a 
                            href="work-detail.php?slug=<?= urlencode($work['slug']) ?>" 
                            class="btn-details">
                            Vedi progetto →
                        </a>

                    </article>
                <?php endforeach; ?>

            </div>
        <?php endif; ?>

    </section>

    <!-- Stampa il footer -->
<?php renderFooter(); ?>

</body>
</html>