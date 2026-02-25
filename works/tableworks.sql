-- Creazione della tabella works
CREATE TABLE works (
    
    -- Identificatore univoco dell'opera
    -- INT: numero intero
    -- AUTO_INCREMENT: incremento automatico
    -- PRIMARY KEY: chiave primaria
    id INT AUTO_INCREMENT PRIMARY KEY,
    
    -- Titolo dell'opera
    -- VARCHAR(100): massimo 100 caratteri
    -- NOT NULL: campo obbligatorio
    titolo VARCHAR(100) NOT NULL,
    
    -- Slug dell'opera (versione per URL)
    -- VARCHAR(100): massimo 100 caratteri
    -- NOT NULL: campo obbligatorio
    -- UNIQUE: non possono esistere slug duplicati
    slug VARCHAR(100) NOT NULL UNIQUE,
    
    -- Descrizione dettagliata dell'opera
    -- TEXT: testo lungo
    -- NOT NULL: campo obbligatorio
    descrizione TEXT NOT NULL,
    
    -- Percorso o nome del file immagine
    -- VARCHAR(255): adatto per URL o path
    -- Campo facoltativo (può essere NULL)
    immagine VARCHAR(255),
    
    -- ID della categoria associata
    -- INT: numero intero
    -- NOT NULL: ogni opera deve avere una categoria
    category_id INT NOT NULL,
    
    -- Data e ora di creazione del record
    -- DATETIME: formato data + ora
    -- DEFAULT CURRENT_TIMESTAMP: impostato automaticamente
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    -- Definizione della chiave esterna
    -- category_id fa riferimento a categories(id)
    -- ON DELETE CASCADE: elimina le opere se viene eliminata la categoria
    FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE CASCADE
);