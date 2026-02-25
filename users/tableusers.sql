-- Creazione della tabella users
CREATE TABLE users (
    
    -- Identificatore univoco dell'utente
    -- INT: numero intero
    -- AUTO_INCREMENT: si incrementa automaticamente
    -- PRIMARY KEY: chiave primaria della tabella
    id INT AUTO_INCREMENT PRIMARY KEY,
    
    -- Email dell'utente
    -- VARCHAR(100): massimo 100 caratteri
    -- NOT NULL: campo obbligatorio
    -- UNIQUE: non può esistere più di una email uguale
    email VARCHAR(100) NOT NULL UNIQUE,
    
    -- Password dell'utente
    -- VARCHAR(255): massimo 255 caratteri (adatto per hash)
    -- NOT NULL: campo obbligatorio
    password VARCHAR(255) NOT NULL
);