<?php 
/**
 * Sicurezza: Verifica l'autenticazione dell'utente.
 * require_once interrompe l'esecuzione se auth.php non viene trovato,
 * garantendo che solo utenti autorizzati vedano il form.
 */
require_once __DIR__ . '/../auth.php'; 
?>

<h2>Nuova Categoria</h2>

<form method="POST" action="store.php">
    
    <label>Nome</label><br>
    <input type="text" name="nome" required><br><br>

    <label>Slug</label><br>
    <input type="text" name="slug" required><br><br>

    <button type="submit">Salva</button>
</form>