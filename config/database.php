<?php
// config/database.php
require_once __DIR__ . '/config.php';

$DB_HOST = '127.0.0.1';
$DB_NAME = 'biblioteca_personal';
$DB_USER = 'root';
$DB_PASS = ''; // pon tu contraseña

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("DB Connection failed: " . $e->getMessage());
}
?>
