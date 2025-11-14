<?php
/*
 * Database Connection Settings
 */

$host = '127.0.0.1';    // or 'localhost'
$db_name = 'bce_attendance'; // Your database name
$username = 'root';         // Default XAMPP username
$password = '';             // Default XAMPP password is blank

// Set DSN (Data Source Name)
$dsn = "mysql:host=$host;dbname=$db_name;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

$pdo = null; // Initialize $pdo
try {
    // Create a new PDO (PHP Data Objects) connection
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (\PDOException $e) {
    // If connection fails, stop the script and show the error
    // This is critical for debugging
    http_response_code(500);
    die("Database connection failed: " . $e->getMessage());
}