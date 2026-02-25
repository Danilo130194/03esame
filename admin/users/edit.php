<?php
// Include il file di autenticazione
// Impedisce l’accesso alla pagina a utenti non loggati
require_once '../auth.php';

// Include la configurazione del database
// Rende disponibile la connessione PDO tramite la variabile $pdo
require_once '../../config/database.php';

// Controlla che l’ID dell’utente sia stato passato tramite GET
// Se mancante, interrompe l’esecuzione dello script
if (!isset($_GET['id'])) {
    die('ID utente mancante');
}

// Converte l’ID ricevuto in intero per maggiore sicurezza
$id = (int) $_GET['id'];

// Prepara la query per recuperare i dati dell’utente dal database
// L’uso dei placeholder protegge da SQL Injection
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");

// Esegue la query passando l’ID dell’utente
$stmt->execute([$id]);

// Recupera il risultato come array associativo
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Verifica che l’utente esista nel database
// Se non trovato, interrompe l’esecuzione dello script
if (!$user) {
    die('Utente non trovato');
}
?>

<!-- Titolo della pagina di modifica utente -->
<h2>Modifica utente</h2>

<!-- Form per la modifica dei dati dell’utente -->
<!-- I dati vengono inviati tramite metodo POST al file update.php -->
<form method="POST" action="update.php">

    <!-- Campo nascosto che contiene l’ID dell’utente -->
    <!-- Serve a identificare il record da aggiornare -->
    <input type="hidden" name="id" value="<?= $user['id'] ?>">

    <!-- Campo per la modifica del nome dell’utente -->
    <label>Nome</label><br>
    <input type="text" name="nome" value="<?= htmlspecialchars($user['nome']) ?>" required><br><br>

    <!-- Campo per la modifica dell’email dell’utente -->
    <label>Email</label><br>
    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required><br><br>

    <!-- Selezione del ruolo dell’utente -->
    <label>Ruolo</label><br>
    <select name="ruolo">
        <!-- Opzione Admin selezionata se il ruolo attuale è admin -->
    <option value="admin" <?= $user['ruolo'] === 'admin' ? 'selected' : '' ?>>Admin</option>

        <!-- Opzione Editor selezionata se il ruolo attuale è editor -->
    <option value="editor" <?= $user['ruolo'] === 'editor' ? 'selected' : '' ?>>Editor</option>
    </select><br><br>

    <!-- Pulsante per inviare le modifiche -->
    <button type="submit">Salva modifiche</button>
</form>
