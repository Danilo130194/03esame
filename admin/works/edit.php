<?php
// Include il file di autenticazione
// Impedisce l’accesso alla pagina a utenti non loggati
require_once __DIR__ . '/../auth.php';

// Include la configurazione del database
// Rende disponibile la connessione PDO tramite la variabile $pdo
require_once __DIR__ . '/../../config/database.php';

// Recupera l’ID del lavoro passato tramite GET
// Se non presente, assegna valore null
$id = $_GET['id'] ?? null;

// Prepara la query per recuperare il lavoro dal database
// L’uso del placeholder protegge da SQL Injection
$stmt = $pdo->prepare("SELECT * FROM works WHERE id = ?");

// Esegue la query passando l’ID del lavoro
$stmt->execute([$id]);

// Recupera i dati del lavoro
$work = $stmt->fetch();

// Verifica che il lavoro esista
// In caso contrario interrompe l’esecuzione dello script
if (!$work) {
    die("Lavoro non trovato");
}

// Recupera tutte le categorie dal database
// Serve per popolare dinamicamente la select del form
$categories = $pdo->query("SELECT * FROM categories ORDER BY nome")->fetchAll();
?>

<!-- Titolo della pagina di modifica del lavoro -->
<h2>Modifica Lavoro</h2>

<!-- Form per la modifica dei dati del lavoro -->
<!-- I dati vengono inviati tramite metodo POST al file update.php -->
<form method="POST" action="update.php">

    <!-- Campo nascosto che contiene l’ID del lavoro -->
    <!-- Serve a identificare il record da aggiornare -->
    <input type="hidden" name="id" value="<?= $work['id'] ?>">

    <!-- Campo per la modifica del titolo del lavoro -->
    <label>Titolo</label><br>
    <input type="text" name="titolo" value="<?= htmlspecialchars($work['titolo']) ?>" required><br><br>

    <!-- Campo per la modifica dello slug del lavoro -->
    <!-- Lo slug viene utilizzato per la costruzione dell’URL -->
    <label>Slug</label><br>
    <input type="text" name="slug" value="<?= htmlspecialchars($work['slug']) ?>" required><br><br>

    <!-- Campo per la modifica della descrizione del lavoro -->
    <label>Descrizione</label><br>
    <textarea name="descrizione" required><?= htmlspecialchars($work['descrizione']) ?></textarea><br><br>

    <!-- Campo per la modifica del nome file dell’immagine -->
    <label>Immagine</label><br>
    <input type="text" name="immagine" value="<?= htmlspecialchars($work['immagine']) ?>"><br><br>

    <!-- Select per la scelta della categoria del lavoro -->
    <!-- La categoria attuale viene preselezionata -->
    <label>Categoria</label><br>
    <select name="category_id" required>
        <?php
        // Ciclo per stampare una option per ogni categoria presente nel database
        foreach ($categories as $cat):
        ?>
            <option value="<?= $cat['id'] ?>"
                <?= $cat['id'] == $work['category_id'] ? 'selected' : '' ?>>
                <!-- Nome della categoria escapato per prevenire XSS -->
                <?= htmlspecialchars($cat['nome']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <!-- Pulsante per inviare le modifiche -->
    <button type="submit">Aggiorna</button>
</form>
