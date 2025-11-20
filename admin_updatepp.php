<?php
session_start();
$conn = new mysqli("localhost", "root", "", "Hep_website");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$admin_id = $_SESSION['user_id'];
$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';

// Handle image upload
$image_path = '';
if (!empty($_FILES['image']['name'])) {
    $target_dir = "images/admins/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);

    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $filename = "admin_{$admin_id}." . $ext;
    $target_file = $target_dir . $filename;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
        $image_path = $target_file;
    }
}

// Build query
if ($image_path) {
    $sql = "UPDATE users SET username=?, email=?, image_path=? WHERE id=? AND role='admin'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $username, $email, $image_path, $admin_id);
} else {
    $sql = "UPDATE users SET username=?, email=? WHERE id=? AND role='admin'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $username, $email, $admin_id);
}

if ($stmt->execute()) {
    $_SESSION['update_success'] = "Profile updated successfully!";
} else {
    $_SESSION['update_error'] = "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
header("Location: Admin_dashboard.php");
exit();
?>
