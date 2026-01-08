<?php
// includes/db.php
declare(strict_types=1);

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'streamverse'); // change if different
define('DB_USER', 'root');        // change to your DB user
define('DB_PASS', '');            // change to your DB password
define('DB_CHARSET', 'utf8mb4');

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    // In production, do not display errors like this
    die("Database connection failed: " . $e->getMessage());
}
