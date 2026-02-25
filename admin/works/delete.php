<?php
// Include il file di autenticazione
// Impedisce l’accesso allo script a utenti non autorizzati
require_once __DIR__ . '/../auth.php';

// Include la configurazione del database
// Rende disponibile la connessione PDO tramite la variabile $pdo
require_once __DIR__ . '/../../config/database.php';

// Recupera l’ID del lavoro da eliminare passato tramite GET
// Serve a identificare il record da cancellare
$id = $_GET['id'];

// Prepara la query SQL per eliminare il lavoro dal database
// L’uso del placeholder protegge da SQL Injection
$stmt = $pdo->prepare("DELETE FROM works WHERE id = ?");

// Esegue la query passando l’ID del lavoro da eliminare
$stmt->execute([$id]);

// Reindirizza l’utente alla pagina principale dei lavori
// Evita l’eliminazione multipla in caso di refresh della pagina
header("Location: index.php");

// Interrompe l’esecuzione dello script dopo il redirect
exit;
