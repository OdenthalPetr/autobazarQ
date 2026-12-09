<?php
/**
 * Databázová konfigurace
 * Odenthal Autobazar
 */

// Databázové údaje
define('DB_HOST', 'localhost');
define('DB_NAME', 'odenthal_autobazar');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_PORT', 3306);
define('DB_CHARSET', 'utf8mb4');

// Pokus o připojení k databázi
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . 
        ";port=" . DB_PORT . 
        ";dbname=" . DB_NAME . 
        ";charset=" . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    // Chyba připojení
    header("HTTP/1.1 500 Internal Server Error");
    die("Chyba připojení k databázi: " . $e->getMessage());
}

// Výchozí nastavení
date_default_timezone_set('Europe/Prague');

// Konstanta pro kořenový adresář webu
define('BASE_URL', 'http://localhost/odenthal-car-garage');
define('BASE_PATH', dirname(dirname(__FILE__)));

?>
