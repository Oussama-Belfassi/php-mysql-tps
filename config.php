<?php
// Shared PDO connection - adapt credentials to your WAMP/XAMPP/MAMP setup
require_once __DIR__ . '/config_helpers_fallback.php';

$host = "localhost";
$dbname = "tp_php";
$user = "root";
$pass = "";   // XAMPP / WAMP: empty  |  MAMP: "root"

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . htmlspecialchars($e->getMessage()));
}
