<?php
session_start();
include("Db.php");

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch clubs from database
$clubs = mysqli_query($conn, "SELECT * FROM clubs ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Clubs</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="product.css">
<script src="https://kit.fontawesome.com/dbed6b6114.js" crossorigin="anonymous"></script>
</head>
<body>

<div id="navbar-container"></div>

<div class="page-wrapper">
    <h1 style="text-align:center; margin-bottom:30px;">Our Clubs</h1>

    <div class="club-grid">
        <?php 
        if (mysqli_num_rows($clubs) > 0) {
            while ($club = mysqli_fetch_assoc($clubs)) { ?>
                <div class="club-card">
                    <img src="<?= htmlspecialchars($club['image']); ?>" alt="<?= htmlspecialchars($club['name']); ?>">
                    <div class="card-body">
                       <?php 
$category_class = !empty($club['category_class']) ? htmlspecialchars($club['category_class']) : '';
?>


                            <?= htmlspecialchars($club['category']); ?>
                        </span>
                        <h3 class="card-title"><?= htmlspecialchars($club['name']); ?></h3>
                        <p class="card-text"><?= nl2br(htmlspecialchars($club['description'])); ?></p>
                        <a href="register_club.php?club_id=<?= $club['id']; ?>" class="btn">Register</a>
                    </div>
                </div>
        <?php 
            }
        } else { ?>
            <p style="text-align:center;">No clubs available.</p>
        <?php } ?>
    </div>
</div>

<div id="footer-container"></div>

<script>
fetch('navbar.html')
  .then(r => r.text())
  .then(h => document.getElementById('navbar-container').innerHTML = h);

fetch('footer.html')
  .then(r => r.text())
  .then(h => document.getElementById('footer-container').innerHTML = h);
</script>

</body>
</html>
