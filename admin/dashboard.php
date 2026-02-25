<?php
// Avvia la sessione PHP
// Necessaria per accedere ai dati dell’utente autenticato
session_start();

// Verifica che l’utente sia loggato
// Se la variabile di sessione 'user' non è impostata,
// l’accesso alla dashboard viene bloccato
if (!isset($_SESSION['user'])) {

    // Reindirizza alla pagina di login
    header('Location: login.php');

    // Interrompe l’esecuzione dello script
    exit;
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <!-- Imposta la codifica dei caratteri -->
    <meta charset="UTF-8">

    <!-- Titolo della pagina -->
    <title>Dashboard</title>
</head>
<body>

<!-- Messaggio di benvenuto -->
<!-- Il nome dell’utente viene escapato per prevenire XSS -->
<h1>Benvenuto <?= htmlspecialchars($_SESSION['user']['nome']) ?></h1>

<!-- Menu di navigazione della dashboard -->
<ul>
    <li><a href="users/index.php">Gestione Utenti</a></li>
    <li><a href="categories/index.php">Gestione Categorie</a></li>
    <li><a href="works/index.php">Gestione Lavori</a></li>
    <li><a href="logout.php">Logout</a></li>
</ul>

</body>
</html>
