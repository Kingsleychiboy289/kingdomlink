<?php
$host = '127.0.0.1';
$db   = 'kingdomlink_fresh'; // your actual database name
$user = 'root';
$pass = '';            // empty if default in XAMPP
$port = '3307';        // ✅ Updated to match your XAMPP MySQL port

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
