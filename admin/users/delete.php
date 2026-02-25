<?php
require_once '../auth.php';
require_once '../../config/database.php';

// accetta SOLO POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Metodo non consentito');
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    die('ID non valido');
}

// (opzionale ma consigliato) evita di cancellare se stesso
if ($id === $_SESSION['user_id']) {
    die('Non puoi eliminare il tuo account');
}

// verifica che l’utente esista
$stmt = $pdo->prepare("SELECT id FROM users WHERE id = :id");
$stmt->execute(['id' => $id]);

if (!$stmt->fetch()) {
    die('Utente non trovato');
}

// elimina
$stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
$stmt->execute(['id' => $id]);

header('Location: index.php');
exit;
