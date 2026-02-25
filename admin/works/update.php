<?php
// Include il file di autenticazione
// Garantisce che solo utenti autorizzati possano eseguire l’aggiornamento
require_once __DIR__ . '/../auth.php';

// Include la configurazione del database
// Rende disponibile la connessione PDO
require_once __DIR__ . '/../../config/database.php';

// Recupera l’ID del lavoro da aggiornare
$id = $_POST['id'];

// Recupera e normalizza i dati inviati dal form
// trim() rimuove spazi bianchi inutili
$titolo = trim($_POST['titolo']);
$slug = trim($_POST['slug']);
$descrizione = trim($_POST['descrizione']);
$immagine = trim($_POST['immagine']);

// Recupera l’ID della categoria e lo forza a intero
$category_id = (int) $_POST['category_id'];

// Prepara la query di aggiornamento del lavoro
// L’uso dei placeholder protegge da SQL Injection
$stmt = $pdo->prepare("
    UPDATE works
    SET titolo = ?, slug = ?, descrizione = ?, immagine = ?, category_id = ?
    WHERE id = ?
");

// Esegue la query passando i dati da aggiornare
$stmt->execute([
    $titolo,
    $slug,
    $descrizione,
    $immagine,
    $category_id,
    $id
]);

// Reindirizza alla pagina di elenco lavori dopo l’aggiornamento
header("Location: index.php");
exit;
