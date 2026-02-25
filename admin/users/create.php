<?php 
session_start();
if (!empty($_SESSION['errors'])) {
    foreach ($_SESSION['errors'] as $error) {
        echo "<p style='color:red;'>$error</p>";
    }
    unset($_SESSION['errors']);
}
// Include il file di autenticazione
// Verifica che l’utente sia loggato prima di accedere alla pagina di backend
require_once '../auth.php';

// Include il file di configurazione del database
// Fornisce la connessione PDO tramite la variabile $pdo
require_once '../../config/database.php';


?>
<!DOCTYPE html>
<html lang="it">
<body>

<form method="POST" action="store.php">
<h2>Nome</h2>
    <input type="text" name="nome" required minlength="3">
<h2>Email</h2>
    <input type="email" name="email" required>
<h2>Password</h2>
    <input type="password" name="password" required minlength="6">

    <select name="ruolo">
        <option value="admin">Admin</option>
        <option value="editor">Editor</option>
    </select>

    <button type="submit">Salva</button>
</form>

</body>
</html>
