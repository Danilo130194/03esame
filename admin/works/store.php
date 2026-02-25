<?php
// Include il file di autenticazione
// Impedisce l’accesso allo script a utenti non autorizzati
require_once '../auth.php';

// Include la configurazione del database
// Rende disponibile la connessione PDO
require_once '../../config/database.php';

// Array per raccogliere eventuali errori di validazione
$errors = [];

// Recupera e normalizza i dati inviati dal form tramite POST
// trim() rimuove eventuali spazi bianchi iniziali e finali
$titolo = trim($_POST['titolo'] ?? '');
$slug = trim($_POST['slug'] ?? '');
$descrizione = trim($_POST['descrizione'] ?? '');
$immagine = trim($_POST['immagine'] ?? '');

// Recupera l’ID della categoria e lo forza a intero
$category_id = (int) ($_POST['category_id'] ?? 0);

// Validazione: il titolo è obbligatorio
if ($titolo === '') {
    $errors[] = "Titolo obbligatorio";
}

// Validazione: lo slug è obbligatorio
if ($slug === '') {
    $errors[] = "Slug obbligatorio";
}

// Validazione: la categoria deve essere valida
if ($category_id <= 0) {
    $errors[] = "Categoria non valida";
}

// Se sono presenti errori di validazione
// li salva in sessione e reindirizza al form di creazione
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header('Location: create.php');
    exit;
}

// Prepara la query di inserimento del nuovo lavoro nel database
// L’uso dei placeholder protegge da SQL Injection
$stmt = $pdo->prepare("
    INSERT INTO works (titolo, slug, descrizione, immagine, category_id, created_at)
    VALUES (?, ?, ?, ?, ?, NOW())
");

// Esegue la query passando i dati validati
$stmt->execute([
    $titolo,
    $slug,
    $descrizione,
    $immagine,
    $category_id
]);

// Reindirizza alla pagina di elenco lavori dopo l’inserimento
header('Location: index.php');
exit;
