<?php 
ini_set("auto_detect_line_endings", true);

// Includo la configurazione del database
require_once __DIR__ . '/config/database.php';

try {
    $stmt = $pdo->query("SELECT * FROM categories");
    $categories = $stmt->fetchAll();
} catch (PDOException $e) {
    // Tabella mancante o altro errore DB: fallback a array vuoto e log per debug
    $categories = [];
    error_log("DB error fetching categories: " . $e->getMessage());
}

require_once('Utility.php');
use MieClassi\Utility as UT;

// Recupera la voce selezionata dal menu (se presente nella richiesta)
$selezionato = UT::richiestaHTTP("selezionato") ?? null;
$selezionatoSub = UT::richiestaHTTP("selezionatoSub") ?? null;

// Il menu è ora completamente generato dal DB (nessun file JSON usato)
?>

<!DOCTYPE html>
<html lang="it">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pagina Home-Develope</title>
  <link href="css/style.css" rel="stylesheet">
  <script>
// Script per la gestione del menu su dispositivi mobili
// Permette di aprire/chiudere i sottomenu cliccando sulle voci principali
  document.addEventListener('DOMContentLoaded', function() {
    // Gestione submenu su mobile
    const submenuItems = document.querySelectorAll('.has-submenu > a');
    
    submenuItems.forEach(item => {
        item.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                e.preventDefault();
                const parent = this.parentElement;
                parent.classList.toggle('active');
            }
        });
    });
});
</script>
  
</head>

<body>

<?php
// Funzione per renderizzare il menu di navigazione principale (DB-only)
function renderMenu()
{
    global $pdo, $selezionato, $selezionatoSub;

    echo '<nav id="hamburger-menu" class="hamburger-menu">
        <a href="#hamburger-menu" class="label-controllo" title="Apri il menu di navigazione"><span></span></a>
        <a href="#main" class="label-controlloChiuso" title="Chiudi il menu di navigazione"><span></span></a>
        <a href="index.php" class="logo" title="Torna alla pagina principale">DEVELOPE</a>
        <ul id="menu">';

    // HOME
    $homeClass = ($selezionato == 1) ? ' class="selezionato"' : '';
    echo "<li$homeClass><a class=\"vociMenu\" href=\"index.php#1\" title=\"Vai alla Home page\">Home</a></li>";

    // PORTFOLIO (sottomenu fissi: HTML, CSS, PHP, JAVA, JSON, SQL)
    $portfolioClass = ($selezionato == 2) ? ' class="selezionato has-submenu"' : ' class="has-submenu"';
    // Recupera il primo lavoro per link Portfolio principale
    $stmtWork = $pdo->query("SELECT slug FROM works ORDER BY created_at DESC LIMIT 1");
    $firstWork = $stmtWork->fetch();
    $portfolioLink = $firstWork ? ("work-detail.php?slug=" . urlencode($firstWork['slug'])) : "#";
    echo "<li$portfolioClass><a class=\"vociMenu\" href=\"$portfolioLink\" title=\"Vai al dettaglio portfolio\">Portfolio</a>";

    
   try {
    $stmt = $pdo->prepare("
        SELECT id, nome, slug 
FROM categories
ORDER BY nome

    ");
    $stmt->execute();
    $subs = $stmt->fetchAll();
} catch (PDOException $e) {
    $subs = [];
    error_log("Errore query categories: " . $e->getMessage());
}


 if (!empty($subs)) {
    echo '<ul class="submenu">';
    foreach ($subs as $sub) {
        // Prende il primo lavoro della categoria per il link
        $stmtWorkCat = $pdo->prepare("SELECT slug FROM works WHERE category_id = (SELECT id FROM categories WHERE slug = ?) ORDER BY created_at DESC LIMIT 1");
        $stmtWorkCat->execute([$sub['slug']]);
        $firstWorkCat = $stmtWorkCat->fetch();
        $subUrl = $firstWorkCat ? ("work-detail.php?slug=" . urlencode($firstWorkCat['slug'])) : "#";
        echo "<li><a class=\"vociMenu sub\" href=\"$subUrl\">" . htmlspecialchars($sub['nome']) . "</a></li>";
    }
    echo '</ul>';
}

    echo '</li>';
    // CHI SIAMO (ABOUT)
    $aboutClass = ($selezionato == 3) ? ' class="selezionato"' : '';
    echo "<li$aboutClass><a class=\"vociMenu\" href=\"index.php#3\" title=\"Vai alla sezione Chi Siamo\">Chi Siamo</a></li>";

    // CONTATTI
    $contactClass = ($selezionato == 4) ? ' class="selezionato"' : '';
    echo "<li$contactClass><a class=\"vociMenu\" href=\"index.php#4\" title=\"Vai alla sezione Contatti\">Contatti</a></li>";

    echo '</ul></nav>';
}

// Funzione per renderizzare il footer del sito
function renderFooter()
{
    echo '<footer class="site-footer">
        <div class="footer">
        <div class="footer-text">2026 Developex.</div>
            <a href="https://www.iubenda.com/privacy-policy/30079030" class="iubenda-black iubenda-noiframe iubenda-embed" title="Privacy Policy ">Privacy Policy</a><script type="text/javascript">(function (w,d) {var loader = function () {var s = d.createElement("script"), tag = d.getElementsByTagName("script")[0]; s.src="https://cdn.iubenda.com/iubenda.js"; tag.parentNode.insertBefore(s,tag);}; if(w.addEventListener){w.addEventListener("load", loader, false);}else if(w.attachEvent){w.attachEvent("onload", loader);}else{w.onload = loader;}})(window, document);</script>
            <a href="https://www.iubenda.com/privacy-policy/30079030/cookie-policy" class="iubenda-black iubenda-noiframe iubenda-embed" title="Cookie Policy ">Cookie Policy</a><script type="text/javascript">(function (w,d) {var loader = function () {var s = d.createElement("script"), tag = d.getElementsByTagName("script")[0]; s.src="https://cdn.iubenda.com/iubenda.js"; tag.parentNode.insertBefore(s,tag);}; if(w.addEventListener){w.addEventListener("load", loader, false);}else if(w.attachEvent){w.attachEvent("onload", loader);}else{w.onload = loader;}})(window, document);</script>    
        </div>
    </footer>';
}
?>

</body>
</html>
