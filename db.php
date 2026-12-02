<?php
// db.php

// 1. Settings for local XAMPP
$host = 'localhost';
$db   = 'pezeshket_db';
$user = 'root';
$pass = ''; // XAMPP default has no password
$charset = 'utf8mb4'; // Crucial for Persian text

// 2. Build the connection string (DSN)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// 3. Set PDO options for security and error handling
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Return arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Real prepared statements
];

// 4. Try to connect
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // If it fails, show the error (only for local development!)
    die("Database connection failed: " . $e->getMessage());
}
?>