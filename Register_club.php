<?php
session_start();
include("Db.php");

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$msg = '';
$club_id = 0;
$club_name = '';

// Get club ID from URL
if (isset($_GET['club_id'])) {
    $club_id = intval($_GET['club_id']);
    // Fetch club name from database
    $club_result = mysqli_query($conn, "SELECT name FROM clubs WHERE id = $club_id LIMIT 1");
    if ($club_result && mysqli_num_rows($club_result) > 0) {
        $club_data = mysqli_fetch_assoc($club_result);
        $club_name = $club_data['name'];
    } else {
        $msg = "❌ Club not found.";
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $matric_no = mysqli_real_escape_string($conn, $_POST['matric_no']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $club_id = intval($_POST['club_id']); // club ID from hidden input
    $user_id = $_SESSION['user_id'];

    // Ensure club exists
    $check_club = mysqli_query($conn, "SELECT name FROM clubs WHERE id = $club_id LIMIT 1");
    if ($check_club && mysqli_num_rows($check_club) > 0) {
        $club_data = mysqli_fetch_assoc($check_club);
        $club_name = $club_data['name'];

        // Insert registration
        $sql = "INSERT INTO club_registrations (matric_no, email, club_id, user_id) 
                VALUES ('$matric_no', '$email', '$club_id', '$user_id')";
        if (mysqli_query($conn, $sql)) {
            $msg = "✅ Successfully registered for $club_name!";
        } else {
            $msg = "❌ Error: " . mysqli_error($conn);
        }
    } else {
        $msg = "❌ Invalid club selection.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register Club</title>
<link rel="stylesheet" href="navbar.css">
<link rel="stylesheet" href="footer.css">
<link rel="stylesheet" href="Register_club.css">
<script src="https://kit.fontawesome.com/dbed6b6114.js" crossorigin="anonymous"></script>
</head>
<body>

<!-- Navbar -->
<div id="navbar-container"></div>

<!-- Main content -->
<div class="page-wrapper">
    <div class="register-section">
        <div class="register-card">
            <h1>Register <span>Club</span></h1>
            <p class="subtitle">Register for <b><?= htmlspecialchars($club_name) ?></b></p>

            <?php if(!empty($msg)) echo "<p class='success'>$msg</p>"; ?>

            <form class="register-form" method="POST">
                <input type="hidden" name="club_id" value="<?= $club_id ?>">

                <label for="matric_no">Matric No</label>
                <input type="text" id="matric_no" name="matric_no" placeholder="Enter your Matric No" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>

                <button type="submit" class="btn-submit">Register</button>
                <a href="product.php" class="btn-cancel">Cancel</a>
            </form>
        </div>
    </div>
</div>

<!-- Footer -->
<div id="footer-container"></div>

<script>
fetch('navbar.html').then(r=>r.text()).then(h=>document.getElementById('navbar-container').innerHTML = h);
fetch('footer.html').then(r=>r.text()).then(h=>document.getElementById('footer-container').innerHTML = h);
</script>

</body>
</html>
