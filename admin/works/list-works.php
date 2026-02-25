<?php
// Include il file di autenticazione
// Consente l’accesso alla pagina solo agli utenti loggati
require_once __DIR__ . '/auth.php'; 

// Include la configurazione del database
// Rende disponibile la connessione PDO
require_once __DIR__ . '/../config/database.php';

// Esegue una query per recuperare i lavori dal database
// Viene effettuata una JOIN con la tabella categories
// per ottenere il nome della categoria associata a ogni lavoro
// I risultati sono ordinati per data di creazione decrescente
$stmt = $pdo->query("
    SELECT 
        w.id,
        w.titolo,
        w.created_at,
        c.nome AS categoria
    FROM works w
    JOIN categories c ON w.category_id = c.id
    ORDER BY w.created_at DESC
");

// Recupera tutti i lavori come array
$works = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <!-- Imposta la codifica dei caratteri -->
    <meta charset="UTF-8">

    <!-- Titolo della pagina -->
    <title>Lista lavori</title>
</head>
<body>

<!-- Titolo principale della pagina -->
<h1>Lista lavori</h1>

<!-- Link alla pagina di inserimento di un nuovo lavoro -->
<p>
    <a href="work-create.php">➕ Inserisci nuovo lavoro</a>
</p>

<!-- Verifica se non sono presenti lavori nel database -->
<?php if (empty($works)): ?>
    <!-- Messaggio mostrato in assenza di lavori -->
    <p>Nessun lavoro presente.</p>
<?php else: ?>
    <!-- Tabella per la visualizzazione dei lavori -->
    <table border="1" cellpadding="6">
        <tr>
            <!-- Intestazioni della tabella -->
            <th>Titolo</th>
            <th>Categoria</th>
            <th>Data</th>
            <th>Azioni</th>
        </tr>

        <!-- Ciclo sui lavori recuperati dal database -->
        <?php foreach ($works as $work): ?>
            <tr>
                <!-- Titolo del lavoro, escapato per sicurezza -->
                <td><?= htmlspecialchars($work['titolo']) ?></td>

                <!-- Nome della categoria associata -->
                <td><?= htmlspecialchars($work['categoria']) ?></td>

                <!-- Data di creazione del lavoro -->
                <td><?= htmlspecialchars($work['created_at']) ?></td>

                <!-- Azioni disponibili sul lavoro -->
                <td>
                    <!-- Link alla pagina di modifica del lavoro -->
                    <a href="work-edit.php?id=<?= $work['id'] ?>">Modifica</a> |

                    <!-- Link per l’eliminazione del lavoro con conferma JavaScript -->
                    <a href="work-delete.php?id=<?= $work['id'] ?>"
                       onclick="return confirm('Sei sicuro di voler eliminare questo lavoro?')">
                       Elimina
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
</body>
</html>
