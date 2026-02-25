<?php
// Include il file di autenticazione
// Serve a verificare che l’utente sia loggato prima di accedere al backend
require_once __DIR__ . '/../auth.php';

// Include la configurazione del database
// Fornisce la connessione PDO tramite la variabile $pdo
require_once __DIR__ . '/../../config/database.php';

// Esegue una query per recuperare tutte le categorie dal database
// Le categorie vengono ordinate alfabeticamente per nome
$categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();?>

<!-- Titolo della sezione di gestione categorie -->
<h2>Categorie</h2>

<!-- Link alla pagina di creazione di una nuova categoria -->
<a href="create.php">+ Nuova categoria</a>

<!-- Tabella che visualizza l’elenco delle categorie -->
<table border="1" cellpadding="5">
<tr>
    <!-- Intestazioni della tabella -->
    <th>ID</th>
    <th>Nome</th>
    <th>Slug</th>
    <th>Azioni</th>
</tr>

<?php
// Ciclo foreach per stampare una riga della tabella per ogni categoria presente nel database
foreach ($categories as $cat):
?>
<tr>
    <!-- ID univoco della categoria -->
    <td><?= $cat['id'] ?></td>

    <!-- Nome della categoria (escapato per prevenire XSS) -->
    <td><?= htmlspecialchars($cat['nome']) ?></td>

    <!-- Slug della categoria (escapato per prevenire XSS) -->
    <td><?= htmlspecialchars($cat['slug']) ?></td>

    <!-- Azioni disponibili: modifica ed eliminazione -->
    <td>
        <!-- Link alla pagina di modifica della categoria -->
        <a href="edit.php?id=<?= $cat['id'] ?>">Modifica</a> |

        <!-- Link alla pagina di eliminazione con conferma JavaScript -->
        <form method="POST" action="delete.php" style="display:inline;">
    <input type="hidden" name="id" value="<?= $cat['id'] ?>">
    <button type="submit" onclick="return confirm('Eliminare?')">
        Elimina
    </button>
</form>
    </td>
</tr>
<?php endforeach; ?>
</table>
