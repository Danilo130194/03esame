<?php
// Include il file di autenticazione
// Impedisce l’accesso alla pagina a utenti non loggati
require_once '../auth.php';

// Include la configurazione del database
// Rende disponibile la connessione PDO tramite la variabile $pdo
require_once '../../config/database.php';

// Recupera l’elenco delle categorie dal database
// Serve per popolare dinamicamente la select del form
$stmt = $pdo->query("SELECT id, nome FROM categories ORDER BY nome");
$categories = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <!-- Imposta la codifica dei caratteri -->
    <meta charset="UTF-8">

    <!-- Titolo della pagina -->
    <title>Nuovo Lavoro</title>
</head>
<body>

<!-- Titolo della pagina di inserimento nuovo lavoro -->
<h2>Nuovo Lavoro</h2>

<!-- Form per l’inserimento di un nuovo lavoro -->
<!-- I dati vengono inviati tramite metodo POST al file store.php -->
<form method="POST" action="store.php">

    <!-- Campo per il titolo del lavoro -->
    <label for="titolo">Titolo</label><br>
    <input type="text" name="titolo" id="titolo" required><br><br>

    <!-- Campo per lo slug del lavoro -->
    <!-- Lo slug viene usato per l’URL del dettaglio -->
    <label for="slug">Slug</label><br>
    <input type="text" name="slug" id="slug" required><br><br>

    <!-- Campo per la descrizione del lavoro -->
    <label for="descrizione">Descrizione</label><br>
    <textarea name="descrizione" id="descrizione" required></textarea><br><br>

    <!-- Campo per il nome del file immagine associato al lavoro -->
    <label for="immagine">Immagine (nome file)</label><br>
    <input type="text" name="immagine" id="immagine"><br><br>

    <!-- Select per la scelta della categoria del lavoro -->
    <!-- Le opzioni vengono generate dinamicamente dal database -->
    <label for="category_id">Categoria</label><br>
    <select name="category_id" id="category_id" required>
        <option value="">-- seleziona --</option>

        <?php
        // Ciclo per stampare una option per ogni categoria presente nel database
        foreach ($categories as $cat):
        ?>
            <option value="<?= $cat['id'] ?>">
                <!-- Nome della categoria escapato per prevenire XSS -->
                <?= htmlspecialchars($cat['nome']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <!-- Pulsante di invio del form -->
    <button type="submit">Salva lavoro</button>

</form>

</body>
</html>
