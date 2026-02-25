<?php
// Include il file di autenticazione
// Consente l’accesso alla pagina solo agli utenti loggati
require_once '../auth.php';

// Include la configurazione del database
// Rende disponibile la connessione PDO tramite la variabile $pdo
require_once '../../config/database.php';

// Esegue una query per recuperare l’elenco degli utenti dal database
// I risultati vengono ordinati per ID in ordine decrescente
$stmt = $pdo->query("SELECT id, nome, email, ruolo FROM users ORDER BY id DESC");

// Recupera tutti i record come array associativo
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Titolo della pagina di gestione utenti -->
<h2>Utenti</h2>

<!-- Link alla pagina di creazione di un nuovo utente -->
<a href="create.php">➕ Nuovo utente</a>

<!-- Tabella per la visualizzazione dell’elenco utenti -->
<table border="1" cellpadding="8">
    <tr>
        <!-- Intestazioni della tabella -->
        <th>ID</th>
        <th>Nome</th>
        <th>Email</th>
        <th>Ruolo</th>
        <th>Azioni</th>
    </tr>

    <?php
    // Ciclo foreach per stampare una riga della tabella per ogni utente
    foreach ($users as $user):
    ?>
        <tr>
            <!-- ID univoco dell’utente -->
            <td><?= $user['id'] ?></td>

            <!-- Nome dell’utente (escapato per prevenire XSS) -->
            <td><?= htmlspecialchars($user['nome']) ?></td>

            <!-- Email dell’utente (escapata per prevenire XSS) -->
            <td><?= htmlspecialchars($user['email']) ?></td>

            <!-- Ruolo dell’utente (escapato per prevenire XSS) -->
            <td><?= htmlspecialchars($user['ruolo']) ?></td>

            <!-- Azioni disponibili per l’utente -->
            <td>
                <!-- Link alla pagina di modifica dell’utente -->
                <a href="edit.php?id=<?= $user['id'] ?>">✏️ Modifica</a> 
                <form action="delete.php" method="POST" style="display:inline;" 
          onsubmit="return confirm('Sei sicuro di voler eliminare questo utente?');">
        <input type="hidden" name="id" value="<?= $user['id'] ?>">
        <button type="submit">🗑️ Elimina</button>
    </form>
            </td>
            
        </tr>
    <?php endforeach; ?>
</table>
