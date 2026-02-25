// Attende che il DOM sia completamente caricato prima di eseguire lo script
document.addEventListener('DOMContentLoaded', function () {
    // Seleziona tutti gli elementi form presenti nella pagina
    const forms = document.querySelectorAll('form');

    // Itera su ogni form trovato
    forms.forEach(form => {
        // Aggiunge un event listener all'evento submit del form
        form.addEventListener('submit', function (event) {
            // Verifica se il form è valido secondo le validazioni HTML5
            if (!form.checkValidity()) {
                // Previene l'invio del form al server
                event.preventDefault();
                // Blocca la propagazione dell'evento agli elementi parent
                event.stopPropagation();
                // Mostra un alert all'utente segnalando l'errore di validazione
                alert('Compila correttamente tutti i campi');
            }
        });
    });
});