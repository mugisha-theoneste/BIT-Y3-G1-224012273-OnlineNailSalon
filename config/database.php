<?php
// config/database.php -- database connection (XAMPP defaults)
define('DB_HOST', 'localhost');
define('DB_NAME', 'nail_salon');
define('DB_USER', 'root');
define('DB_PASS', '');            // XAMPP default is an empty password
define('DB_CHARSET', 'utf8mb4');

$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// One shared connection for the whole request
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO($GLOBALS['dsn'], DB_USER, DB_PASS, $GLOBALS['options']);
        } catch (PDOException $e) {
            error_log('DB connection failed: ' . $e->getMessage());   // details go to the private log only
            throw new RuntimeException('Database connection failed.');
        }
    }
    return $pdo;
}
