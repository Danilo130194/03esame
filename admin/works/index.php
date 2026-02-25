<?php
// Include il file di autenticazione
// Serve a limitare l’accesso alla pagina agli utenti autorizzati
require_once __DIR__ . '/../auth.php';

// Include la configurazione del database
// Rende disponibile la connessione PDO tramite la variabile $pdo
require_once __DIR__ . '/../../config/database.php';

// Esegue una query per recuperare tutti i lavori
// Viene effettuata una LEFT JOIN con la tabella categories
// per ottenere il nome della categoria associata a ciascun lavoro
// I risultati sono ordinati per data di creazione decrescente
$stmt = $pdo->query("
    SELECT works.*, categories.nome AS categoria
    FROM works
    LEFT JOIN categories ON works.category_id = categories.id
    ORDER BY works.created_at DESC
");

// Recupera tutti i record come array
$works = $stmt->fetchAll();
?>

<h2>Lavori</h2>

<!-- Link per accedere alla pagina di creazione di un nuovo lavoro -->
<a href="create.php">+ Nuovo lavoro</a>

<!-- Tabella per la visualizzazione dei lavori -->
<table border="1" cellpadding="5">
<tr>
    <!-- Intestazioni della tabella -->
    <th>ID</th>
    <th>Titolo</th>
    <th>Categoria</th>
    <th>Azioni</th>
</tr>

<!-- Ciclo su tutti i lavori recuperati dal database -->
<?php foreach ($works as $work): ?>
<tr>
    <!-- ID del lavoro -->
    <td><?= $work['id'] ?></td>

    <!-- Titolo del lavoro, protetto con htmlspecialchars -->
    <td><?= htmlspecialchars($work['titolo']) ?></td>

    <!-- Nome della categoria associata al lavoro -->
    <td><?= htmlspecialchars($work['categoria']) ?></td>

    <!-- Azioni disponibili: modifica ed eliminazione -->
    <td>
        <!-- Link alla pagina di modifica del lavoro -->
        <a href="edit.php?id=<?= $work['id'] ?>">Modifica</a> |

        <!-- Link per eliminare il lavoro con conferma JavaScript -->
        <a href="delete.php?id=<?= $work['id'] ?>" onclick="return confirm('Eliminare?')">
            Elimina
        </a>
    </td>
</tr>
<?php endforeach; ?>
</table>
