<?php
// Avvia la sessione corrente
// Necessario per poterla poi distruggere
session_start();

// Distrugge completamente la sessione
// Rimuove tutti i dati dell’utente loggato
session_destroy();

// Reindirizza l’utente alla pagina di login
header("Location: login.php");

// Interrompe l’esecuzione dello script
exit;
