<?php
session_start();
$conn = new mysqli("localhost", "root", "", "Hep_website");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check admin session
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch admin info from users table (assuming admin is logged in)
$admin_id = $_SESSION['user_id']; // make sure user_id is stored in session at login
$admin_result = $conn->query("SELECT * FROM users WHERE id=$admin_id AND role='admin'");
if ($admin_result && $admin_result->num_rows > 0) {
    $admin = $admin_result->fetch_assoc();
} else {
    $admin = [
        'username' => 'Admin',
        'email' => 'admin@example.com',
        'image_path' => 'images/admin1.jpg'
    ];
}
?>
