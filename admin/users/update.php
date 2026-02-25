<?php
// Include il file di autenticazione
// Consente l’esecuzione dello script solo a utenti loggati
require_once '../auth.php';

// Include la configurazione del database
// Rende disponibile la connessione PDO tramite la variabile $pdo
require_once '../../config/database.php';

// Verifica che tutti i dati necessari siano stati inviati tramite POST
// In caso contrario interrompe l’esecuzione dello script
if (
    !isset($_POST['id'], $_POST['nome'], $_POST['email'], $_POST['ruolo'])
) {
    die('Dati mancanti');
}

// Recupera e converte l’ID dell’utente in intero
// Serve a identificare il record da aggiornare
$id    = (int) $_POST['id'];

// Recupera e pulisce il nome dell’utente rimuovendo spazi superflui
$nome  = trim($_POST['nome']);

// Recupera e pulisce l’email dell’utente rimuovendo spazi superflui
$email = trim($_POST['email']);

// Recupera il ruolo dell’utente
$ruolo = $_POST['ruolo'];

// Prepara la query SQL per aggiornare i dati dell’utente
// L’uso dei placeholder previene attacchi di SQL Injection
$stmt = $pdo->prepare("
    UPDATE users
    SET nome = ?, email = ?, ruolo = ?
    WHERE id = ?
");

// Esegue la query passando i nuovi valori dell’utente
$stmt->execute([
    $nome,
    $email,
    $ruolo,
    $id
]);

// Reindirizza l’utente alla pagina principale degli utenti
// Evita il reinvio del form in caso di refresh della pagina
header('Location: index.php');
exit;
