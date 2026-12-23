<?php
// includes/db.php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'sodo_marketplace';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    // If the database connection fails, API responses return a clear setup error.
    $pdo = null;
}
