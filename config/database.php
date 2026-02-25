<?php

$isLocal =
    $_SERVER['HTTP_HOST'] === 'localhost' ||
    str_contains($_SERVER['HTTP_HOST'], '.local');

if ($isLocal) {

    // ===== LOCALE =====
    $host = 'localhost';
    $db   = 'portfolio_db';
    $user = 'root';
    $pass = '';
    $port = 3306;

} else {

    // ===== ARUBA =====
    $host = '31.11.39.251';   
    $db   = 'Sql1897396_1';
    $user = 'Sql1897396';
    $pass = 'Ronald123.';
    $port = 3306;
}

$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {

    if ($isLocal) {
        die("Errore DB: " . $e->getMessage());
    }

    die("Errore di connessione al database");
}
