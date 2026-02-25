<?php

// Include configurazione database (connessione PDO)
require_once 'config/database.php';

// Include file con funzioni riutilizzabili (menu, footer)
require_once __DIR__ . '/funzioni.php';


// Recupera lo slug dall'URL (?slug=...)
$slug = $_GET['slug'] ?? '';

// Se lo slug è vuoto interrompe lo script
if ($slug === '') {
    die('Slug mancante');
}


// Prepara la query per recuperare il progetto
$stmt = $pdo->prepare("
    SELECT 
        works.*, -- Tutte le colonne della tabella works
        
        -- Nome della categoria associata
        categories.nome AS category_name
        
    FROM works
    
    -- LEFT JOIN per collegare la categoria (anche se non esiste)
    LEFT JOIN categories 
        ON works.category_id = categories.id
    
    -- Filtra per slug (parametro nominativo)
    WHERE works.slug = :slug
    
    -- Restituisce massimo un risultato
    LIMIT 1
");

// Esegue la query passando il valore in modo sicuro
$stmt->execute(['slug' => $slug]);

// Recupera il risultato come array associativo
$work = $stmt->fetch(PDO::FETCH_ASSOC);

// Se non trova il progetto interrompe lo script
if (!$work) {
    die('Progetto non trovato');
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    
    <!-- Titolo dinamico della pagina -->
    <title>
        <?= htmlspecialchars($work['titolo'], ENT_QUOTES, 'UTF-8') ?>
    </title>
    
    <!-- Collegamento al CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<!-- Stampa il menu -->
<?php renderMenu(); ?>

<section class="work-detail">

    <!-- Titolo del progetto -->
    <h1>
        <?= htmlspecialchars($work['titolo'], ENT_QUOTES, 'UTF-8') ?>
    </h1>

    <!-- Categoria del progetto -->
    <p class="category">
        <?= htmlspecialchars($work['category_name'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <!-- Mostra immagine solo se esiste -->
    <?php if (!empty($work['immagine'])): ?>
        <img 
            src="<?= htmlspecialchars($work['immagine'], ENT_QUOTES, 'UTF-8') ?>" 
            alt="<?= htmlspecialchars($work['titolo'], ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>

    <!-- Descrizione del progetto -->
    <div class="work-description">
        <?= nl2br(htmlspecialchars($work['descrizione'], ENT_QUOTES, 'UTF-8')) ?>
    </div>

    <!-- Link per tornare alla homepage -->
    <p>
        <a href="index.php" class="btn-back">
            ← Torna alla home
        </a>
    </p>

</section>

<!-- Stampa il footer -->
<?php renderFooter(); ?>

</body>
</html>