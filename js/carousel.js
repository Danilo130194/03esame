// Aspetta che il DOM sia completamente caricato prima di eseguire lo script
document.addEventListener("DOMContentLoaded", function () {

    // Seleziona gli elementi principali del carousel
    const track = document.querySelector(".carousel-track");       // Contenitore che contiene tutte le slide
    const slides = document.querySelectorAll(".carousel-slide");   // Tutte le singole slide
    const nextButton = document.querySelector(".carousel-btn.next"); // Bottone "Avanti"
    const prevButton = document.querySelector(".carousel-btn.prev"); // Bottone "Indietro"
    const dotsContainer = document.querySelector(".carousel-dots");  // Contenitore dei pallini di navigazione

    // Indice della slide attualmente visibile
    let currentIndex = 0;

    /* =========================
       CREAZIONE DEI DOTS
    ========================= */
    slides.forEach((_, index) => {
        // Crea un bottone per ogni slide
        const dot = document.createElement("button");

        // Il primo dot viene impostato come attivo
        if (index === 0) dot.classList.add("active");

        // Al click sul dot, aggiorna l'indice e il carousel
        dot.addEventListener("click", () => {
            currentIndex = index;
            updateCarousel();
        });

        // Aggiunge il dot al contenitore
        dotsContainer.appendChild(dot);
    });

    // Seleziona tutti i dots dopo averli creati
    const dots = document.querySelectorAll(".carousel-dots button");

    // Funzione che aggiorna la posizione del carousel e lo stato dei dots
    function updateCarousel() {

        // Sposta il track in orizzontale in base all'indice corrente
        track.style.transform = "translateX(-" + currentIndex * 100 + "%)";

        // Rimuove la classe active da tutti i dots
        dots.forEach(dot => dot.classList.remove("active"));

        // Aggiunge la classe active al dot corrispondente alla slide attuale
        dots[currentIndex].classList.add("active");
    }

    // Evento click sul bottone "Avanti"
    nextButton.addEventListener("click", function () {
        // Incrementa l'indice in modo ciclico
        currentIndex = (currentIndex + 1) % slides.length;
        updateCarousel();
    });

    // Evento click sul bottone "Indietro"
    prevButton.addEventListener("click", function () {
        // Decrementa l'indice in modo ciclico
        currentIndex = (currentIndex - 1 + slides.length) % slides.length;
        updateCarousel();
    });

});