<?php
// Database credentials
$host = "localhost";
$db   = "rock_concert_db";
$user = "root";
$pass = ""; // Default XAMPP password is empty
$charset = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
     // Establishing the connection
     $pdo = new PDO($dsn, $user, $pass);
     // Set error mode to exception for better debugging
     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
     die("Connection failed: " . $e->getMessage());
}
?>