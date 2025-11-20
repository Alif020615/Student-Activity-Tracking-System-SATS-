<?php
$host = "localhost";       // Database host
$user = "root";           // Your DB username (change if different)
$pass = "";               // Your DB password (set in phpMyAdmin)
$dbname = "Hep_website";  // Your database name

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
