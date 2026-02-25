<?php
// Include il file di autenticazione
// Impedisce l’accesso allo script a utenti non autorizzati
require_once '../auth.php';

// Include la configurazione del database
// Fornisce la connessione PDO tramite la variabile $pdo
require_once '../../config/database.php';

// Avvia la sessione PHP

// Array che conterrà i messaggi di errore di validazione
$errors = [];

// Recupera e pulisce i dati inviati tramite POST
// trim() rimuove eventuali spazi bianchi superflui
$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$ruolo = $_POST['ruolo'] ?? 'editor';

// Validazione del nome
// Deve essere presente e contenere almeno 3 caratteri
if ($nome === '' || strlen($nome) < 3) {
    $errors[] = "Il nome deve contenere almeno 3 caratteri";
}

// Validazione dell’email
// filter_var verifica che l’email abbia un formato valido
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email non valida";
}

// Validazione della password
// Deve contenere almeno 6 caratteri
if (strlen($password) < 6) {
    $errors[] = "La password deve contenere almeno 6 caratteri";
}

// Se sono presenti errori di validazione
// vengono salvati in sessione e l’utente viene reindirizzato al form
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header('Location: create.php');
    exit;
}

// Crittografa la password prima di salvarla nel database
// password_hash utilizza un algoritmo sicuro (bcrypt)
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Prepara la query SQL per l’inserimento del nuovo utente
// L’uso dei parametri nominati protegge da SQL Injection
$stmt = $pdo->prepare("
INSERT INTO users (nome, email, password, ruolo)
    VALUES (:nome, :email, :password, :ruolo)
");

// Esegue la query passando i valori da inserire
$stmt->execute([
    'nome' => $nome,
    'email' => $email,
    'password' => $hashed,
    'ruolo' => $ruolo
]);

// Reindirizza l’utente alla pagina principale degli utenti
// Evita il reinvio del form in caso di refresh
header('Location: index.php');
exit;
