<?php
// Database configuration for ecommerce_watch_db
$host = 'localhost'; // Usually 'localhost' for local development
$dbname = 'ecommerce_watch_db'; // Your database name
$username = 'root'; // Default XAMPP/MAMP username
$password = ''; // Default XAMPP/MAMP password (empty for XAMPP)

// Create a new PDO instance (PHP Data Objects)
try {
    // Connect to MySQL database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Set error mode to exception for better error handling
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Set default fetch mode to associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Optional: Set timezone
    // $pdo->exec("SET time_zone = '+00:00'");
    
    // Optional: Show success message (remove in production)
    // error_log("Connected to database successfully: $dbname");
    
} catch(PDOException $e) {
    // Handle connection error
    die("Database connection failed: " . $e->getMessage());
}

// Optional: Set timezone for the session
date_default_timezone_set('Africa/Nairobi'); // Or your timezone
?>