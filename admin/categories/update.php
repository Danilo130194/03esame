<?php
// Include il file di autenticazione
// Impedisce l’accesso a utenti non loggati nell’area backend
require_once __DIR__ . '/../auth.php';

// Include la configurazione del database
// Rende disponibile la connessione PDO tramite la variabile $pdo
require_once __DIR__ . '/../../config/database.php';

// Recupera l’ID della categoria inviato tramite POST
// Serve a identificare il record da aggiornare
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("ID non valido");
}


// Recupera e pulisce il nome della categoria rimuovendo spazi superflui
$nome = trim($_POST['nome']);

// Recupera e pulisce lo slug della categoria rimuovendo spazi superflui
$slug = trim($_POST['slug']);

// Prepara la query SQL per aggiornare i dati della categoria selezionata
// L’uso dei placeholder previene attacchi di SQL Injection
$stmt = $pdo->prepare("UPDATE categories SET nome = ?, slug = ? WHERE id = ?");

// Esegue la query passando i valori da aggiornare
$stmt->execute([$nome, $slug, $id]);

// Reindirizza l’utente alla pagina principale delle categorie
// Evita il reinvio del form in caso di refresh della pagina
header("Location: index.php");

// Interrompe l’esecuzione dello script dopo il redirect
exit;
