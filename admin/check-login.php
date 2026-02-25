<?php
// Avvia la sessione PHP
// Necessaria per gestire l’autenticazione dell’utente
session_start();

// Include la configurazione del database
// Rende disponibile la connessione PDO
require_once __DIR__ . '/../config/database.php';

// Recupera i dati inviati dal form di login
// Usa l’operatore null coalescing per evitare errori
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Prepara la query per recuperare l’utente in base all’email
// L’uso dei placeholder protegge da SQL Injection
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");

// Esegue la query passando l’email inserita
$stmt->execute([$email]);

// Recupera i dati dell’utente
$user = $stmt->fetch();

// Verifica che l’utente esista e che la password inserita sia corretta
// password_verify confronta la password in chiaro con l’hash salvato nel database
if ($user && password_verify($password, $user['password'])) {

    $_SESSION['user'] = [
        'id' => $user['id'],
        'nome' => $user['nome'],
        'email' => $user['email'],
        'ruolo' => $user['ruolo']
    ];

    header("Location: dashboard.php");
    exit;
}

// Se il login fallisce, reindirizza alla pagina di login con parametro di errore
header("Location: login.php?error=1");
exit;
