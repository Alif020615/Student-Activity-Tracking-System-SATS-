<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UPTM Student Registration</title>
<link rel="stylesheet" href="register.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

<div class="container">
    <!-- Left panel -->
    <div class="left">
        <h1>Welcome to UPTM Registration</h1>
        <img src="images/login.jpg" alt="Registration Image">
    </div>

    <!-- Right panel -->
    <div class="right">
        <h2>Register as Student</h2>

        <?php
        if (isset($_SESSION['register_error'])) {
            echo '<p class="error">' . $_SESSION['register_error'] . '</p>';
            unset($_SESSION['register_error']);
        }
        if (isset($_SESSION['register_success'])) {
            echo '<p class="success">' . $_SESSION['register_success'] . '</p>';
            unset($_SESSION['register_success']);
        }
        ?>

        <form action="register-process.php" method="POST" enctype="multipart/form-data">
            <label for="id">Student ID</label>
            <input type="text" name="id" placeholder="Enter your student ID" required>

            <label for="username">Username</label>
            <input type="text" name="username" placeholder="Enter your username" required>

            <label for="email">Email</label>
            <input type="email" name="email" placeholder="Enter your email" required>

            <label for="course">Course</label>
            <input type="text" name="course" placeholder="Enter your course" required>

            <label for="password">Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>

            <label for="profile_image">Profile Image</label>
            <input type="file" name="profile_image" accept=".jpg,.jpeg,.png" required>

            <button type="submit" name="register">Register</button>
        </form>

        <div id="redirect-login">
            Already have an account? <a href="login.php">Log In</a>
        </div>
    </div>
</div>

</body>
</html>
