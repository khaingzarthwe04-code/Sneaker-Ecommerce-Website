<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "kickco_db";

try {
    // Add charset=utf8mb4 to avoid encoding issues
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username,
     $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Failed to connect: " . $e->getMessage());
}
?>


