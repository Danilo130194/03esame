<?php
// Verifica l'autenticazione dell'utente prima di caricare la pagina
require_once __DIR__ . '/../auth.php';

// Include la connessione al database (oggetto $pdo)
require_once __DIR__ . '/../../config/database.php';

// Recupera l'ID dalla query string (URL). Se non esiste, imposta a null
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("ID non valido");
}

// Prepara la query SQL per evitare SQL Injection
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");

// Esegue la query passando l'ID recuperato
$stmt->execute([$id]);

// Recupera i dati della categoria come array associativo
$cat = $stmt->fetch();

// Se l'ID non esiste o la query non restituisce risultati, interrompe l'esecuzione
if (!$cat) {
    die("Categoria non trovata");
}
?>

<h2>Modifica Categoria</h2>

<form method="POST" action="update.php">
    <input type="hidden" name="id" value="<?= $cat['id'] ?>">

    <label>Nome</label><br>
    <input type="text" name="nome" value="<?= htmlspecialchars($cat['nome']) ?>" required><br><br>

    <label>Slug</label><br>
    <input type="text" name="slug" value="<?= htmlspecialchars($cat['slug']) ?>" required><br><br>

    <button type="submit">Aggiorna</button>
</form>