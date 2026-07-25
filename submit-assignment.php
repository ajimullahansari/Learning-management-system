<?php
// Database Connection Details
$host     = "localhost";
$user     = "root";
$password = ""; // Default XAMPP password blank hota hai
$dbname   = "lms_db";

try {
    // PDO Connection String
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    
    // Set PDO Error and Fetch Modes
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database Connection Error: " . $e->getMessage());
}
?>