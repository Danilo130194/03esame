<?php
require_once __DIR__ . '/../config/database.php';

// Dati admin
$nome = 'Admin';
$email = 'admin@mail.test';
$password = password_hash('admin123', PASSWORD_DEFAULT);
$ruolo = 'admin';

try {

    // Controlla se esiste già
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
        echo "Admin già presente nel database";
        exit;
    }

    // Query corretta (colonne REALI della tabella)
    $sql = "INSERT INTO users (nome, email, password, ruolo)
            VALUES (?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nome, $email, $password, $ruolo]);

    echo "Admin creato con successo";

} catch (PDOException $e) {
    die("Errore: " . $e->getMessage());
}