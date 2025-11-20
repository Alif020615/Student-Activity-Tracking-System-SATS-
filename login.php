<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css">
    <title>Login</title>
</head>
<body>
    <div class="container">
        <div class="left">
            <img src="images/login.jpg" alt="Background Image">
        </div>
        <div class="right">
            <h2>Login</h2>

            <?php
            if (isset($_SESSION["login_error"])) {
                echo '<p style="color:red; text-align:center;">' . $_SESSION["login_error"] . '</p>';
                unset($_SESSION["login_error"]);
            }
            ?>

            <form id="loginForm" action="login-process.php" method="POST">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" placeholder="Enter your username" required>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>

                <button type="submit">Login</button>
                <p id="redirect-register">Don’t have an account? <a href="register.php">Sign Up</a></p>
            </form>
        </div>
    </div>
</body>
</html>
