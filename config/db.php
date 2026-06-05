<?php
/**
 * Database connection (PDO).
 * Update the credentials below to match your XAMPP / hosting setup.
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'omg-restaurant');
define('DB_USER', 'root');      // XAMPP default
define('DB_PASS', '');          // XAMPP default is empty

$pdo = null;
$db_error = null;

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $ex) {
    // Public pages degrade gracefully; forms/admin should check $pdo before use.
    $db_error = $ex->getMessage();
}
