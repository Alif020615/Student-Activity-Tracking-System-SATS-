<?php
session_start();
$conn = new mysqli("localhost", "root", "", "hep_website");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['register'])) {
    $id = trim($_POST['id']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'student'; // always student

    // Handle profile image upload
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $image_name = basename($_FILES["profile_image"]["name"]);
    $target_file = $target_dir . uniqid("img_") . "_" . $image_name;

    if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
        $image_path = $target_file;
    } else {
        $_SESSION['register_error'] = "Failed to upload image.";
        header("Location: register.php");
        exit;
    }

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $_SESSION['register_error'] = "Email already exists!";
        header("Location: register.php");
        exit;
    }

    // Insert new user record
    $stmt = $conn->prepare("INSERT INTO users (id, username, email, password, course, role, image_path)
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $id, $username, $email, $password, $course, $role, $image_path);

    if ($stmt->execute()) {
        $_SESSION['register_success'] = "Registration successful!";
    } else {
        $_SESSION['register_error'] = "Database error: " . $conn->error;
    }

    $stmt->close();
    $check->close();
    $conn->close();

    header("Location: register.php");
    exit;
}
?>
