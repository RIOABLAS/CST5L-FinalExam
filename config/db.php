<?php
// Database Configuration File
// This file establishes a connection to the MySQL database

// Database credentials
$db_host = "localhost";
$db_name = "todo_database";
$db_user = "root";
$db_password = "";

try {
    // Create PDO connection to MySQL database
    $conn = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8",
        $db_user,
        $db_password
    );
    
    // Set error mode to exception for better error handling
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    // Display error message if connection fails
    die("Database Connection Failed: " . $e->getMessage());
}
?>
