<?php
// Include il file di autenticazione
// Consente l’accesso alla pagina solo agli utenti autorizzati
require_once __DIR__ . '/auth.php'; 

// Include la configurazione del database
// Rende disponibile la connessione PDO
require_once __DIR__ . '/../config/database.php';

// Verifica la presenza e la validità dell’ID passato tramite GET
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    // Interrompe l’esecuzione se l’ID non è valido
    die('ID non valido');
}

// Converte l’ID in intero per maggiore sicurezza
$id = (int)$_GET['id'];

// Prepara la query per recuperare la categoria dal database
// L’uso dei placeholder protegge da SQL Injection
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");

// Esegue la query passando l’ID della categoria
$stmt->execute([$id]);

// Recupera i dati della categoria
$cat = $stmt->fetch();

// Verifica che la categoria esista
// In caso contrario interrompe lo script
if (!$cat) {
    die('Categoria non trovata');
}

// Controlla se il form è stato inviato tramite POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recupera e normalizza i dati inviati dal form
    $nome = trim($_POST['nome']);
    $slug = trim($_POST['slug']);

    // Verifica che i campi non siano vuoti
    if ($nome !== '' && $slug !== '') {

        // Prepara la query di aggiornamento della categoria
        $stmt = $pdo->prepare(
            "UPDATE categories SET nome=?, slug=? WHERE id=?"
        );

        // Esegue la query passando i nuovi valori
        $stmt->execute([$nome, $slug, $id]);

        // Reindirizza alla lista delle categorie dopo l’aggiornamento
        header('Location: categories-list.php');
        exit;
    }
}
?>

<!-- Titolo della pagina -->
<h1>Modifica Categoria</h1>

<!-- Form per la modifica dei dati della categoria -->
<form method="post">

    <!-- Campo per il nome della categoria -->
    <label>Nome</label><br>
    <input type="text" name="nome" value="<?= htmlspecialchars($cat['nome']) ?>"><br><br>

    <!-- Campo per lo slug della categoria -->
    <label>Slug</label><br>
    <input type="text" name="slug" value="<?= htmlspecialchars($cat['slug']) ?>"><br><br>

    <!-- Pulsante di invio del form -->
    <button type="submit">Aggiorna</button>
</form>
