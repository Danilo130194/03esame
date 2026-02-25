<?php
    require_once __DIR__ . '/includes/frontend-functions.php';
    $works = getAllWorks();
    
    // Assicura che $works sia sempre un array
    if (!is_array($works)) {
        $works = [];
    }
// ======================================================
// FILE: index.php
// DESCRIZIONE:
// Pagina principale del sito portfolio personale.
// Contiene:
// - Connessione al database
// - Recupero dati dinamici (categorie, lavori)
// - Rendering menu e footer
// - Sezioni frontend statiche
// - Gestione e validazione del form contatti
// ======================================================


// ------------------------------------------------------
// INCLUSIONE FUNZIONI FRONTEND (menu, footer, utilità UI)
// ------------------------------------------------------
require_once 'includes/frontend-functions.php';

// Recupero iniziale delle categorie (fallback)
$categories = getCategories();




// ------------------------------------------------------
// FUNZIONI DI SUPPORTO E CLASSE UTILITY
// ------------------------------------------------------
include_once ('funzioni.php');
require_once('Utility.php');

// Alias della classe Utility
use MieClassi\Utility as UT;


// ------------------------------------------------------
// INIZIALIZZAZIONE VARIABILI FORM CONTATTI
// ------------------------------------------------------
$nome = $cognome = $email = $telefono = $argomento = $oggetto = $testo = "";

// Classi CSS per evidenziare errori di validazione
$clsErroreNome = $clsErroreCognome = $clsErroreEmail = $clsErroreTelefono =
$clsErroreArgomento = $clsErroreOggetto = $clsErroreTesto = "";

// Flag che indica se il form è stato inviato correttamente
$inviato = false;


// ------------------------------------------------------
// GESTIONE INVIO FORM CONTATTI (VALIDAZIONE SERVER-SIDE)
// ------------------------------------------------------
if (UT::richiestaHTTP("inviato") == 1) {

    // Contatore errori
    $valido = 0;

    // Classe CSS per campi errati
    $clsErrore = ' class="errore" ';

    // Recupero dati inviati dal form
    $nome = UT::richiestaHTTP("nome");
    $cognome = UT::richiestaHTTP("cognome");
    $email = UT::richiestaHTTP("email");
    $telefono = UT::richiestaHTTP("telefono");
    $argomento = UT::richiestaHTTP("argomento");
    $oggetto = UT::richiestaHTTP("oggetto");
    $testo = UT::richiestaHTTP("testo");

    // ---------------- VALIDAZIONI ----------------

    // Nome: obbligatorio, max 25 caratteri
    if (($nome != "") && (strlen($nome) <= 25)) {
        $clsErroreNome = "";
    } else {
        $valido++;
        $clsErroreNome = $clsErrore;
        $nome = "";
    }

    // Cognome: obbligatorio
    if (($cognome != "") && UT::controllaRangeStringa($cognome, 0, 25)) {
        $clsErroreCognome = "";
    } else {
        $valido++;
        $clsErroreCognome = $clsErrore;
        $cognome = "";
    }

    // Email: formato valido e lunghezza corretta
    if (($email != "") && UT::controllaRangeStringa($email, 10, 100) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $clsErroreEmail = "";
    } else {
        $valido++;
        $clsErroreEmail = $clsErrore;
        $email = "";
    }

    // Telefono: facoltativo
    if (($telefono == "") || UT::controllaRangeStringa($telefono, 5, 20)) {
        $clsErroreTelefono = "";
    } else {
        $valido++;
        $clsErroreTelefono = $clsErrore;
        $telefono = "";
    }

    // Argomento: obbligatorio
    if ($argomento != "") {
        $clsErroreArgomento = "";
    } else {
        $valido++;
        $clsErroreArgomento = $clsErrore;
        $argomento = "";
    }

    // Oggetto: obbligatorio
    if (($oggetto != "") && UT::controllaRangeStringa($oggetto, 4, 100)) {
        $clsErroreOggetto = "";
    } else {
        $valido++;
        $clsErroreOggetto = $clsErrore;
        $oggetto = "";
    }

    // Testo messaggio: obbligatorio
    if (($testo != "") && UT::controllaRangeStringa($testo, 10, 500)) {
        $clsErroreTesto = "";
    } else {
        $valido++;
        $clsErroreTesto = $clsErrore;
        $testo = "";
    }

    // Se non ci sono errori il form è valido
    $inviato = ($valido == 0);
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
  <!-- Meta di base -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Libreria icone -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Titolo pagina -->
  <title>Pagina Home Developex</title>

  <!-- Foglio di stile principale -->
  <link href="css/style.css" rel="stylesheet">
</head>

<script type="text/javascript" src="https://embeds.iubenda.com/widgets/00e44b87-be45-4a30-960e-8f204e0746cd.js"></script>

<!-- ======================================================
     SCRIPT SLIDER CINEMATICO
     Gestisce lo scorrimento manuale delle slide
====================================================== -->
<script>
document.addEventListener("DOMContentLoaded", function() {
  const slides = document.querySelectorAll(".slide");
  const prevBtn = document.querySelector(".prev");
  const nextBtn = document.querySelector(".next");
  let currentSlide = 0;

  // Mostra la slide attiva
  function showSlide(index) {
    slides.forEach((slide, i) => {
      slide.classList.toggle("active", i === index);
    });
  }

  // Slide successiva
  nextBtn.addEventListener("click", () => {
    currentSlide = (currentSlide + 1) % slides.length;
    showSlide(currentSlide);
  });

  // Slide precedente
  prevBtn.addEventListener("click", () => {
    currentSlide = (currentSlide - 1 + slides.length) % slides.length;
    showSlide(currentSlide);
  });
});
</script>

<body>

<?php
// Inizializzazione variabili menu per evitare warning
if (!isset($arr)) $arr = [];
if (!isset($selezionato)) $selezionato = null;
if (!isset($selezionatoSub)) $selezionatoSub = null;
?>

<!-- MENU DINAMICO -->
<?php renderMenu(); ?>

<!-- ======================================================
     DA QUI IN POI: SEZIONI FRONTEND STATICHE
     (cover, skill, portfolio, about, contatti, ecc.)
     Tutte le sezioni sono strutturate semanticamente
     e stilizzate tramite CSS responsive
====================================================== -->

  <!-- Sezione Cover -->
<section class="cover" id="1" data-nome="Home" title="vai alla sezione Home">
  <div class="cover-name">
    <h1>Chiera Danilo</h1>
  </div>

  <div class="cover-content">
    <div class="cover-text">
      <h2>Benvenuti nel mio mondo creativo</h2>
      <p>
        Sono un designer e sviluppatore appassionato, con una visione moderna
        e un approccio curato ai dettagli. Trasformo idee in esperienze digitali
        che lasciano il segno.
      </p>
      <a href="#21"><button>Scopri di più</button></a>
    </div>

    <div class="cover-video">
      <video autoplay muted loop playsinline>
        <source src="video/video_cover.mp4" type="video/mp4">
        Il tuo browser non supporta il video.
      </video>
    </div>
  </div>
</section>


<main>
  <section class="skill" id="21" data-nome="Skill" title="vai alla sezione Skill">
  <div class="container">
    <h2 class="section-title">Le mie skill</h2>
    <p class="section-intro">Ecco le principali competenze che metto a disposizione dei miei clienti.</p>

    <div class="skills-grid">
      <div class="skill-card">
        <i class="fa-solid fa-code"></i>
        <h3>Web Development</h3>
        <p>Realizzo siti web moderni, responsive e ottimizzati per la performance.</p>
      </div>

      <div class="skill-card">
        <i class="fa-solid fa-paintbrush"></i>
        <h3>Web Design</h3>
        <p>Creo layout accattivanti e intuitivi con attenzione all’esperienza utente.</p>
      </div>

      <div class="skill-card">
        <i class="fa-solid fa-mobile-screen"></i>
        <h3>Responsive Design</h3>
        <p>Adatto ogni sito a tutti i dispositivi, garantendo una navigazione fluida.</p>
      </div>

      <div class="skill-card">
        <i class="fa-solid fa-server"></i>
        <h3>PHP & MySQL</h3>
        <p>Gestisco back-end dinamici, database e funzionalità personalizzate.</p>
      </div>

      <div class="skill-card">
        <i class="fa-solid fa-search"></i>
        <h3>SEO & Performance</h3>
        <p>Ottimizzo siti per i motori di ricerca e per tempi di caricamento rapidi.</p>
      </div>

      <div class="skill-card">
        <i class="fa-solid fa-lightbulb"></i>
        <h3>Brand Identity</h3>
        <p>Aiuto a costruire un'immagine coerente e professionale online.</p>
      </div>
    </div>
  </div>
</section>

  <!-- Sezione Skills -->
<section class="creative Skill" id="22" data-nome="creative skill" title="vai alla sezione creazione skill">
  <div class="container">
    <div class="creative-content">

      <!-- Colonna sinistra -->
      <div class="creative-text">
        <h2 class="section-title">Competenze Creative</h2>
        <p>
          Unisco tecnica e creatività per dare vita a progetti grafici completi e coerenti. 
          Lavoro con strumenti professionali per la realizzazione di grafiche, loghi, video e materiali digitali 
          che valorizzano l'identità visiva del cliente.
        </p>
      </div>

      <!-- Colonna destra -->
      <div class="creative-skills">
        <div class="skill-bar">
          <div class="label">
            <span>Photoshop</span>
            <span class="percent">90%</span>
          </div>
          <div class="bar"><span style="width: 90%;"></span></div>
        </div>

        <div class="skill-bar">
          <div class="label">
            <span>Illustrator</span>
            <span class="percent">90%</span>
          </div>
          <div class="bar"><span style="width: 90%;"></span></div>
        </div>

        <div class="skill-bar">
          <div class="label">
            <span>Premiere</span>
            <span class="percent">75%</span>
          </div>
          <div class="bar"><span style="width: 80%;"></span></div>
        </div>
      </div>
    </div>
  </div>
</section>

  <!-- Sezione Percorso accademico -->
<section class="percorso-accademico" id="23" data-nome="Percorso Accademico" title="vai alla sezione percorso accademico">
  <div class="container">
    <h2>Percorso Accademico</h2>
    <p class="descrizione">
      Un viaggio di crescita continua tra studio, esperienza e passione per l'apprendimento e la pratica professionale.
    </p>

    <div class="statistiche">
      <div class="stat">
        <i class="fa-solid fa-diagram-project"></i>
        <h3>10</h3>
        <p>Progetti completati</p>
      </div>

      <div class="stat">
        <i class="fa-solid fa-lightbulb"></i>
        <h3>20</h3>
        <p>Competenze</p>
      </div>

      <div class="stat">
        <i class="fa-solid fa-graduation-cap"></i>
        <h3>47</h3>
        <p>Mesi di studio</p>
      </div>

      <div class="stat">
        <i class="fa-solid fa-briefcase"></i>
        <h3>100%</h3>
        <p>Lavoro per pagare la scuola</p>
      </div>
    </div>
  </div>
</section>


<!-- Sezione nuovo portfolio -->

<section class="sezione-progetti" id="24" data-nome="Progetti" title="vai alla sezione progetti">
  <div class="container">
    <h2>I Miei Progetti</h2>
    <p class="intro">
      Una selezione di lavori e idee che rappresentano il mio percorso tra design, sviluppo e creatività digitale.
    </p>

<!-- Progetto 1 -->
<div class="progetto">
  <div class="testo">
    <h3>Creazione LOGO per le aziende</h3>
    <p>
      Progetto di design per la creazione di un logo aziendale moderno e riconoscibile, utilizzando software di grafica professionale.
      Come sappiamo, la prima cosa che un cliente vede di un'azienda è proprio il logo; per questo avere questo biglietto da visita è fondamentale
      per invogliare la clientela a contattarci.
    </p>
      </div>
  
  <div class="immagine">
    <img src="img/progetti/progetto 1.jpg" alt="Anteprima progetto portfolio">
  </div>
</div>



    <!-- Progetto 2 -->
    <div class="progetto invertito">
      <div class="testo">
        <h3>Creazione di una home page moderna</h3>
        <p>
          Creazione di home page in base alle esigenze del cliente, con un design accattivante e funzionale.
          Utilizzo di HTML5, CSS3 e JavaScript per garantire un'esperienza utente fluida che si adatta a tutti i dispositivi.
        </p>
      </div>
      <div class="immagine">
        <img src="img/progetti/progetto 2.png" alt="Anteprima web app contenuti">
      </div>
    </div>

    <!-- Progetto 3 -->
    <div class="progetto">
      <div class="testo">
        <h3>Menu</h3>
        <p>
          Progettazione di menu per migliorare la fluidità della navigazione web.
          Viviamo in un mondo dove è importante sfruttare al meglio il tempo.
          Con questi menu è possibile passare da una pagina all'altra con un semplice clic.
          Creazione di menu con HTML, CSS e JavaScript.
        </p>
      </div>
      <div class="immagine">
        <img src="img/progetti/progetto 3.png" alt="Anteprima landing page">
      </div>
    </div>

    


    <!-- Progetto 4 -->
    <div class="progetto">
      <div class="testo">
        <h3>Responsive Design</h3>
        <p>
          Struttura la tua pagina web per adattarsi a tutti i dispositivi, garantendo un'esperienza utente ottimale su desktop, tablet e smartphone.
        </p>
      </div>
      <div class="immagine">
        <img src="img/progetti/responsive site.jpg" alt="Anteprima app fotografica">
      </div>
    </div>

    <!-- Progetto 5 -->
    <div class="progetto invertito">
      <div class="testo">
        <h3>Connettiti & Segui: Il Mio Ecosistema Digitale</h3>
        <p>
         Esplora i miei profili social per una visione più dinamica e aggiornata del mio lavoro e dei miei interessi. Qui puoi trovare aggiornamenti in tempo reale, approfondimenti sul processo creativo e una finestra sul mio pensiero nel settore tecnologico. Scegli la piattaforma che preferisci per restare in contatto e unirti alla conversazione.
        </p>
      </div>
      <div class="immagine">
        <img src="img/progetti/icone social.jpg" alt="Anteprima blog tecnologico">
      </div>
    </div>
  </div>

  <!-- Progetto 6 -->

     <!-- Presentazione locale -->

<section class="carousel-section">
    <div class="carousel-container">
                <h1>Sviluppo di design per la crescita delle aziende</h1>


        <div class="carousel-track">

            <div class="carousel-slide active">
                <img src="img/sezione slide carosel/slide1.jpg" alt="Progetto 1">
                <div class="carousel-content">
                    <h2>Presentazione locale</h2>
                    <p>L'obiettivo è creare un legame diretto con il territorio.
                       Questa sezione spiega come l'attività si inserisce nel contesto geografico e sociale,
                        valorizzando le radici e l'identità del luogo per generare un senso di appartenenza e fiducia nel cliente.</p>
                </div>
            </div>

            <div class="carousel-slide">
                <img src="img/sezione slide carosel/slide2.jpg" alt="Progetto 2">
                <div class="carousel-content">
                    <h2>Prodotti artigianali</h2>
                    <p>Qui si celebra l'autenticità. Descrivere i prodotti artigianali significa mettere
                       l'accento sulla qualità delle materie prime e sulla lavorazione manuale,
                       che si contrappone alla produzione industriale di massa, garantendo un sapore unico e genuino.</p>
                </div>
            </div>

            <div class="carousel-slide">
                <img src="img/sezione slide carosel/slide3.jpg" alt="Progetto 3">
                <div class="carousel-content">
                    <h2>Cura e dettaglio del prodotto</h2>
                    <p>La perfezione nasce dalle piccole cose. Questo punto illustra l'attenzione 
                      maniacale dedicata a ogni singola fase della produzione. Dimostra che nulla 
                      è lasciato al caso e che ogni imperfezione è segno di una lavorazione umana e accurata.</p>
                </div>
            </div>

               <div class="carousel-slide">
                <img src="img/sezione slide carosel/slide4.jpg" alt="Progetto 3">
                <div class="carousel-content">
                    <h2>Design e impiattamento del prodotto</h2>
                    <p>Si mangia prima con gli occhi. Il design e l'estetica del piatto servono a elevare l'esperienza
                       gastronomica. Non si tratta solo di "disporre il cibo", ma di creare una composizione
                       visiva che comunichi modernità, eleganza e rispetto per gli ingredienti.</p>
                </div>
            </div>

             <div class="carousel-slide">
                <img src="img/sezione slide carosel/slide5.jpg" alt="Progetto 3">
                <div class="carousel-content">
                    <h2>Inquadratura che invoglia la scelta del cliente</h2>
                    <p>Il potere del marketing visivo. Attraverso l'uso di prospettive studiate e luci giuste (lo "storytelling visivo"),
                       l'inquadratura deve rendere il prodotto irresistibile.
                       L'obiettivo è scatenare il desiderio immediato e facilitare il processo decisionale del consumatore.</p>
                </div>
            </div>

             <div class="carousel-slide">
                <img src="img/sezione slide carosel/slide6.jpg" alt="Progetto 3">
                <div class="carousel-content">
                    <h2>Scelta della combinazione di un piatto unico</h2>
                    <p>L'equilibrio perfetto tra gusto e nutrizione. Questa sezione spiega la logica dietro l'abbinamento degli
                       ingredienti: non solo un mix di sapori che si esaltano a vicenda,
                       ma una soluzione pratica e completa per il cliente che cerca qualità e completezza in una sola portata.</p>
                </div>
            </div>

        </div>

<button class="carousel-btn prev">&#10094;</button>
<button class="carousel-btn next">&#10095;</button>

<div class="carousel-dots"></div>

    </div>
</section>







<!-- PERCORSO DI STUDIO -->
<section class="percorso studio" id="25" data-nome="Percorso di studio" title="vai alla sezione percorso di studio">
  <!-- Primo blocco: immagine a sinistra, testo a destra -->
  <div class="study-content">
    <div class="study-text">
      <h2>Primo Esame</h2>
      <p>
        Nel mio primo esame ho appreso le basi fondamentali del web design e dello sviluppo front-end.
        Ho imparato a creare pagine web utilizzando HTML per la struttura e CSS per lo stile.
        Semplici layout, tipografia e colori sono stati i primi elementi con cui ho lavorato per realizzare siti web visivamente accattivanti e funzionali.
      </p>
       <div class="study-image">
      <img src="img/sezione esami/esame 1.png" alt="Percorso di studio - Primo Esame">
    </div>
    </div>
  </div>

  <!-- Secondo blocco: immagine a sinistra, testo a destra -->
  <div class="study-content alternate">
    
    <div class="study-text">
      <h2>Secondo Esame</h2>
      <p>
        Nel mio secondo esame ho imparato due linguaggi fondamentali per lo sviluppo back-end: PHP e JSON.
        Attraverso questi linguaggi sono riuscito a creare un sito web dinamico e interattivo, capace di gestire dati in modo efficiente.
        Il PHP mi ha permesso di creare pagine web dinamiche, gestire form e interagire con database, mentre il JSON mi ha aiutato a scambiare dati in modo leggero e strutturato,
        generando contenuti in modo dinamico e migliorando l'esperienza utente complessiva del sito.
      </p>
      <div class="study-image">
      <img src="img/sezione esami/esame 2.png" alt="Percorso di studio - Secondo Esame">
    </div>
    </div>
  </div>
</section>



<!-- Sezione Portfolio -->
<section class="portfolio">
    <h2>Il Mio Portfolio</h2>

    <div class="works-grid">
        <!-- Ho usato questo tipo di codice perchè mi converte i miei caratteri in caratteri speciali in caso di attacchi 
         diventando una speciale dicifratura -->

        <?php foreach ($works as $work): ?>
            <article class="work-card">

                <?php if (!empty($work['immagine'])): ?>
                    <img 
                        src="<?= htmlspecialchars($work['immagine'], ENT_QUOTES, 'UTF-8') ?>" 
                        alt="<?= htmlspecialchars($work['titolo'], ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>

                <h3>
                    <?= htmlspecialchars($work['titolo'], ENT_QUOTES, 'UTF-8') ?>
                </h3>

                <p class="category">
                    <?= htmlspecialchars($work['category_name'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <p class="work-excerpt">
                    <?= htmlspecialchars(mb_substr($work['descrizione'], 0, 150, 'UTF-8'), ENT_QUOTES, 'UTF-8') ?>…
                </p>

                <a 
                    href="work-detail.php?slug=<?= urlencode($work['slug']) ?>" 
                    class="btn-details">
                    Vedi progetto →
                </a>

            </article>
        <?php endforeach; ?>
    </div>
</section>


  <!-- Testimonianze degli utenti -->

<section class="testimonials" id="26" data-nome="Testimonianze" title="vai alla sezione testimonianze">
  <div class="testimonials-header">
    <h2>Le parole dei miei clienti</h2>
    <p>Alcuni feedback di chi ha già collaborato con me</p>
  </div>

  <div class="testimonials-grid">
    <div class="testimonial-card">
      <div class="testimonial-image">
        <img src="img/recensioni/recensione 1.png" alt="Foto di Mario Rossi">
      </div>
      <div class="testimonial-content">
        <p class="testimonial-text">
          “Collaborare con questo sviluppatore è stato un piacere. Ha trasformato le mie idee in un sito veloce, moderno e perfettamente funzionante!”
        </p>
        <h4 class="testimonial-name">Mario Rossi</h4>
        <p class="testimonial-role">Imprenditore</p>
      </div>
    </div>

    <div class="testimonial-card">
      <div class="testimonial-image">
        <img src="img/recensioni/recensione 3.png" alt="Foto di filippo bianchi">
      </div>
      <div class="testimonial-content">
        <p class="testimonial-text">
          “Professionalità, puntualità e una grande attenzione ai dettagli. Consiglio vivamente i suoi servizi di sviluppo web!”
        </p>
        <h4 class="testimonial-name">Filippo Bianchi</h4>
        <p class="testimonial-role">Graphic Designer</p>
      </div>
    </div>

    <div class="testimonial-card">
      <div class="testimonial-image">
        <img src="img/recensioni/recensione 2.png" alt="Foto di loredana columar">
      </div>
      <div class="testimonial-content">
        <p class="testimonial-text">
          “Un vero professionista. Mi ha seguito in ogni fase del progetto con idee innovative e soluzioni rapide.”
        </p>
        <h4 class="testimonial-name">Loredana Columar</h4>
        <p class="testimonial-role">Project Manager</p>
      </div>
    </div>
  </div>
</section>

  <!-- Sezione Chi Siamo -->
<section class="about" id="3" data-nome="Chi Siamo" title="vai alla sezione chi siamo">
  <div class="about-container">
    <div class="about-header">
      <h2>Chi Siamo</h2>
      <p class="subtitle">Innovazione, passione e tecnologia: la nostra storia nasce da un sogno condiviso.</p>
    </div>

    <div class="about-content">
      <div class="about-image">
        <img src="img/team_chi siamo.jpg" alt="Il nostro team al lavoro">
      </div>
      <div class="about-text">
        <h3>La nostra storia</h3>
        <p>C'era una volta a Kriens, una piccola città svizzera ai piedi delle montagne, tre amici appassionati di tecnologia: Danilo, Giulio e Lucia. Tutti e tre erano appassionati di sviluppo web fin dai tempi del liceo, dove passavano le ore a programmare insieme e a sognare di creare qualcosa di grande.</p>
        <p>Un giorno decisero di mettere le loro competenze insieme e fondarono una piccola azienda di sviluppo web nel garage di Danilo. Non avevano molto all'inizio, ma con determinazione e creatività riuscirono a ottenere i primi clienti locali...</p>
        <p>Oggi, l'azienda di web development fondata da Danilo, Giulio e Lucia è un punto di riferimento mondiale nell'innovazione digitale.</p>
      </div>
    </div>

    <div class="mission-vision">
      <div class="mission">
        <h3>La nostra missione</h3>
        <p>Trasformare le idee in realtà digitale, fornendo soluzioni innovative e di alta qualità che superano le aspettative dei nostri clienti in tutto il mondo.</p>
      </div>
      <div class="vision">
        <h3>La nostra visione</h3>
        <p>Diventare un punto di riferimento globale nello sviluppo web, riconosciuti per creatività, competenza e innovazione.</p>
      </div>
    </div>
  </div>
</section>

  <!-- Sezione Curriculum Vitae -->
<section class="cv-download-section">
  <div class="cv-download-content">
    <h1>Entriamo in contatto</h1>
    <p>Scarica il Curriculum Vitae per saperne di più su di me.</p>
    <a href="files/CV-NomeCognome.pdf" class="btn-cv-download" download>
      📄 Scarica il Curriculum
    </a>
  </div>
</section>





  <!-- Sezione Contatti -->
  <section class="contact" id="4" data-nome="Contatti" title="vai alla sezione contatti">
    <h2>Contatti</h2>
    <?php if (!$inviato): ?>
        <p>
            <!-- Spiegazione sulla validazione lato server -->
           Richiedi informazioni o una consulenza:
             Il nostro team è a tua completa disposizione per rispondere a qualsiasi dubbio 
             o per analizzare le tue esigenze specifiche. Compila i campi sottostanti con i dettagli della tua richiesta: ti ricontatteremo entro 24 ore lavorative per fornirti tutto il supporto necessario.
        </p>
        <form action="index.php?inviato=1#4" method="POST" novalidate>
            <fieldset>
                <legend>Contattaci</legend>
                <!-- Ogni campo del form mostra un errore se la validazione fallisce -->
                <label for="nome" <?php echo $clsErroreNome; ?>>Nome <span>*</span></label>
                <input type="text" id="nome" name="nome" placeholder="Nome" required maxlength="25" value="<?php echo htmlspecialchars($nome); ?>" />
                <label for="cognome" <?php echo $clsErroreCognome; ?>>Cognome</label>
                <input type="text" id="cognome" name="cognome" placeholder="Cognome" maxlength="25" value="<?php echo htmlspecialchars($cognome); ?>" />
                <label for="email" <?php echo $clsErroreEmail; ?>>E-mail <span>*</span></label>
                <input type="email" id="email" name="email" placeholder="E-mail" required maxlength="100" minlength="10" value="<?php echo htmlspecialchars($email); ?>" />
                <label for="telefono" <?php echo $clsErroreTelefono; ?>>Telefono</label>
                <input type="tel" id="telefono" name="telefono" placeholder="Telefono" maxlength="20" minlength="5" value="<?php echo htmlspecialchars($telefono); ?>" />
                <label for="argomento" <?php echo $clsErroreArgomento; ?>>Argomento <span>*</span></label>
                <select name="argomento" id="argomento" required>
                    <option value="" <?php echo ($argomento == "") ? 'selected' : ''; ?>>Seleziona argomento</option>
                    <option value="1" <?php echo ($argomento == 1) ? 'selected' : ''; ?>>Informazioni</option>
                    <option value="2" <?php echo ($argomento == 2) ? 'selected' : ''; ?>>Assistenza</option>
                </select>
                <label for="oggetto" <?php echo $clsErroreOggetto; ?>>Oggetto <span>*</span></label>
                <input type="text" id="oggetto" name="oggetto" placeholder="Oggetto" required maxlength="100" value="<?php echo htmlspecialchars($oggetto); ?>" />
                <label for="testo" <?php echo $clsErroreTesto; ?>>Testo <span>*</span></label>
                <textarea id="testo" name="testo" placeholder="Testo" required maxlength="500"><?php echo htmlspecialchars($testo); ?></textarea>
                <button type="submit">Contattaci</button>
            </fieldset>
        </form>
    <?php else: 
        // Se il form è stato inviato correttamente, mostro il riepilogo dei dati
        $argomento = ($argomento == 1) ? "Informazioni" : "Assistenza";
        $str = "<strong>Nome:</strong> %s<br>" .
               "<strong>Cognome:</strong> %s<br>" .
               "<strong>E-Mail:</strong> %s<br>" .
               "<strong>Telefono:</strong> %s<br>" .
               "<strong>Argomento:</strong> %s<br>" .
               "<strong>Oggetto:</strong> %s<br>" .
               "<strong>Testo:</strong><br>%s<br>";
        $str = sprintf(
            $str,
            htmlspecialchars($nome),
            htmlspecialchars($cognome),
            htmlspecialchars($email),
            htmlspecialchars($telefono),
            htmlspecialchars($argomento),
            htmlspecialchars($oggetto),
            nl2br(htmlspecialchars($testo))
        );
        echo "<h3>Grazie per averci contattato</h3>Ecco il riepilogo dei tuoi dati:<br><br>$str";
        // Salvo i dati su file di testo
        $strFile = str_replace('<br>', chr(10), $str);
        $file = 'modulocontatto.txt';
        $strFile = str_repeat("-", 30) . chr(10) . $strFile . chr(10) . str_repeat("-", 30) . chr(10);
        $rit = UT::scriviTesto($file, $strFile);
        if ($rit) {
            echo "<br>" . str_repeat("-", 30) . "<br>Modulo inviato correttamente<br>";
        } else {
            echo "<br>" . str_repeat("-", 30) . "<br>Problema nell'invio del modulo<br>";
        }
    endif; ?>
  </section>
</main>
<?php renderFooter(); ?>

<script src="js/carousel.js"></script>

</body>
</html>