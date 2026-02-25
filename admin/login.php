<?php
// Avvia la sessione PHP
// Necessaria per verificare se l’utente è già autenticato
session_start();

// Controlla se l’utente è già loggato
// In tal caso evita di mostrare il form di login
if (isset($_SESSION['user_id'])) {

    // Reindirizza direttamente alla dashboard
    header("Location: dashboard.php");

    // Interrompe l’esecuzione dello script
    exit;
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <!-- Imposta la codifica dei caratteri -->
    <meta charset="UTF-8">

    <!-- Titolo della pagina di login -->
    <title>Login Backend</title>
</head>
<body>

<!-- Titolo della pagina -->
<h1>Login Backend</h1>

<!-- Form di autenticazione -->
<!-- Invia i dati al file di verifica login -->
<form method="post" action="check-login.php">
    
    <!-- Campo email -->
    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <!-- Campo password -->
    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <!-- Pulsante di invio -->
    <button type="submit">Accedi</button>
</form>

<!-- Messaggio di errore mostrato se le credenziali sono errate -->
<?php if (isset($_GET['error'])): ?>
    <p style="color:red">Credenziali errate</p>
<?php endif; ?>

</body>
</html>
