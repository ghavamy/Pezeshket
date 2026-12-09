<?php
// db.php

// Check if we are on localhost (XAMPP) or the live server
if ($_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['HTTP_HOST'] === '127.0.0.1') {
    // Local XAMPP Settings
    $host = 'localhost';
    $db   = 'pezeshket_db';
    $user = 'root';
    $pass = '';
} else {
    // Live Server Settings (DirectAdmin)
    $host = 'localhost'; // This stays as localhost on the server
    $db   = 'jahsnsab_pezeshket'; // Your full database name
    $user = 'jahsnsab_pezeshket'; // Your full database user
    $pass = 'Pezeshket@2026!'; // The password you typed in
}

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