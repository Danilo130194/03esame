<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../../config/database.php';

// 1. Verifica che la richiesta sia POST per sicurezza
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 2. Recupero e validazione ID
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($id) {
        try {
            $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
            $stmt->execute([$id]);
        } catch (PDOException $e) {
            // Gestione eventuale errore (es. categoria legata ad altri dati)
            error_log($e->getMessage());
        }
    }
}

header("Location: index.php");
exit;