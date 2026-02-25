<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../../config/database.php';

$nome = trim($_POST['nome']);
$slug = trim($_POST['slug']);
if (empty($nome) || empty($slug)) {
    die("Campi obbligatori");
}

$stmt = $pdo->prepare("INSERT INTO categories (nome, slug) VALUES (?, ?)");
$stmt->execute([$nome, $slug]);

header("Location: index.php");
exit;
