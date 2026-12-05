<?php

// Template for the local database settings.
//
// Copy this file to config/database.php and fill in your own values:
//     copy config\database.example.php config\database.php
//
// config/database.php is the file the application actually loads.

$host = "localhost";
$username = "your_database_user";
$password = "your_database_password";
$database = "foundit_campus_db";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>
