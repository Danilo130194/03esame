-- Creazione della tabella "categories"
-- Serve a memorizzare le categorie dei lavori

CREATE TABLE categories (
    -- Identificativo univoco della categoria
    -- Incrementato automaticamente
    id INT AUTO_INCREMENT PRIMARY KEY,

    -- Nome leggibile della categoria
    -- Campo obbligatorio
    nome VARCHAR(50) NOT NULL,

    -- Versione URL-friendly del nome
    -- Deve essere unica per evitare duplicati
    slug VARCHAR(50) NOT NULL UNIQUE
);
