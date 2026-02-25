<?php
// Verifica se una sessione PHP non è già attiva
// In tal caso avvia una nuova sessione
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Controlla se l’utente è autenticato
// La variabile di sessione 'user' viene impostata al login
if (!isset($_SESSION['user'])) {

    // Se l’utente non è loggato, viene reindirizzato alla pagina di login
    header("Location: ../login.php");

    // Interrompe l’esecuzione dello script per evitare accessi non autorizzati
    exit;
}
