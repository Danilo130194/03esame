<?php

namespace MieClassi;

/* Nota: non eseguire operazioni al load del file (es. require DB o query).
   Se servono query, spostarle nei file che le richiedono, es. in funzioni.php. */

/**
 * Questa classe contiene tutti i metodi utili
 * @author Danilo Chiera
 * @copyright 2025
 * @license LGPL
 * @version 1.1.0
 */

class Utility
{
    //-----------------------------------------------------------------
    /**
     * Controlla se una stringa sta all'interno di un range di lunghezza
     * @param string $stringa Stringa da controllare
     * @param integer $min Lunghezza minima
     * @param integer $max Lunghezza massima
     * @return boolean True se la stringa è valida, false altrimenti
     */
    public static function controllaRangeStringa($stringa, $min = null, $max = null)
    {
        $rit = 0;
        $n = strlen($stringa);
        if ($min != null && $n < $min) {
            $rit++;
        }
        if ($max != null && $n > $max) {
            $rit++;
        }
        return ($rit == 0);
    }
    //-----------------------------------------------------------------
    /**
     * Legge il contenuto di un file di testo
     * @param string $file Nome del file
     * @return boolean|string Il contenuto del file o false in caso di errore
     */
    public static function leggiTesto($file)
    {
        $rit = false;
        if (!$fp = fopen($file, 'r')) {
            echo "Non posso aprire il file $file<br>";
        } else {
            if (is_readable($file) === false) {
                echo "Il file $file non è leggibile<br>";
            } else {
                $rit = fread($fp, filesize($file));
            }
        }
        fclose($fp);
        return $rit;
    }
    //-----------------------------------------------------------------
    /**
     * Legge il contenuto di un file CSV e lo restituisce come array
     * @param string $file Nome del file
     * @return boolean|array Array di righe o false in caso di errore
     */
    public static function leggiTestoCSV($file)
    {
        $rit = false;
        $riga = 0;
        if (!$fp = fopen($file, 'r')) {
            echo "Non posso aprire il file $file<br>";
        } else {
            if (is_readable($file) === false) {
                echo "Il file $file non è leggibile<br>";
            } else {
                while (($data = fgetcsv($fp, null, ";")) !== false) {
                    $rit[$riga] = $data;
                    $riga++;
                }
            }
        }
        fclose($fp);
        return $rit;
    }
    //-----------------------------------------------------------------
    /**
     * Estrae dal $_POST o dal $_GET la proprietà richiesta
     * @param string $str Nome della proprietà da cercare
     * @return string|null Il valore trovato o null se non esiste
     */
    public static function richiestaHTTP($str)
    {
        $rit = null;
        if ($str !== null) {
            if (isset($_POST[$str])) {
                $rit = $_POST[$str];
            } elseif (isset($_GET[$str])) {
                $rit = $_GET[$str];
            }
        }
        return $rit;
    }
    //-----------------------------------------------------------------
    /**
     * Scrive del testo in un file (append)
     * @param string $file Nome del file
     * @param string $stringa Testo da inserire
     * @param boolean $commenta Se true, stampa a video l'operazione
     * @return boolean True se scrittura avvenuta, false altrimenti
     */
    public static function scriviTesto($file, $stringa, $commenta = false)
    {
        $rit = false;
        if (!$fp = fopen($file, 'a')) {
            echo "Non posso aprire il file $file<br>";
        } else {
            if (is_writable($file) === false) {
                echo "Il file $file non è scrivibile<br>";
            } else {
                if (!fwrite($fp, $stringa)) {
                    echo "Non posso scrivere il file $file<br>";
                } else {
                    if ($commenta) echo "Operazione completata!<br> Ho scritto:<br>" . str_repeat("-", 20) . "<br>" . str_replace(chr(10), "<br>", $stringa) . "<br>" . str_repeat("-", 20) . "<br>Nel file $file<br>";
                    $rit = true;
                }
            }
        }
        fclose($fp);
        return $rit;
    }

    //-----------------------------------------------------------------
    /**
     * Sanitizza una stringa per output o per confronto
     * @param string $str
     * @return string
     */
    public static function sanitize(string $str): string
    {
        return trim(htmlspecialchars($str, ENT_QUOTES, 'UTF-8'));
    }

    //-----------------------------------------------------------------
    /**
     * Valida un indirizzo email
     * @param string $email
     * @return bool
     */
    public static function validaEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    //-----------------------------------------------------------------
    /**
     * Crea un hash sicuro per la password
     * @param string $password
     * @return string
     */
    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT);
    }

    //-----------------------------------------------------------------
    /**
     * Verifica una password rispetto all'hash
     * @param string $password
     * @param string $hash
     * @return bool
     */
    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    //-----------------------------------------------------------------
    /**
     * Connessione rapida al database usando le costanti DB_* (se definite)
     * Restituisce un oggetto mysqli o lancia un'eccezione
     * @return \mysqli
     * @throws \Exception
     */
    public static function dbConnect(): \mysqli
    {
        $host = defined('DB_HOST') ? DB_HOST : 'localhost';
        $user = defined('DB_USER') ? DB_USER : 'root';
        $pass = defined('DB_PASS') ? DB_PASS : '';
        $name = defined('DB_NAME') ? DB_NAME : null;

        if ($name === null) {
            throw new \Exception('Nome database non definito (DB_NAME)');
        }

        $conn = new \mysqli($host, $user, $pass, $name);
        if ($conn->connect_error) {
            throw new \Exception('Connessione DB fallita: ' . $conn->connect_error);
        }
        $conn->set_charset('utf8mb4');
        return $conn;
    }
}

define("COMMENTA", true);
