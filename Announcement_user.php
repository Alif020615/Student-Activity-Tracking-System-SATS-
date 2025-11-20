<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "hep_website");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch announcements
$result = $conn->query("SELECT * FROM announcements ORDER BY date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Announcements</title>
  <link rel="stylesheet" href="Announcement_user.css">
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
  <script src="https://kit.fontawesome.com/dbed6b6114.js" crossorigin="anonymous"></script>
</head>
<body>
  <div id="navbar-container"></div>

  <!-- Announcement Board -->
  <section class="announcement-board">
    <h1>📢 Announcements</h1>
    <p class="subtitle">Check the latest updates and news</p>

    <div class="grid-board">
      <?php while ($row = $result->fetch_assoc()) { ?>
      <div class="announcement-card">
        <span class="pin-stem"></span>
        <div class="card-header">
          <h3><?php echo htmlspecialchars($row['title']); ?></h3>
        </div>
        <div class="card-body">
          <p><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>
          <?php if (!empty($row['image'])) { ?>
            <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Announcement Image">
          <?php } ?>
        </div>
        <div class="card-footer">
          <i class="fa fa-clock"></i> 
          <?php echo date("F j, Y, g:i A", strtotime($row['date'])); ?>
        </div>
      </div>
      <?php } ?>
    </div>
  </section>

  <div id="footer-container"></div>

  <script>
    // Load navbar
    fetch('navbar.html')
      .then(response => response.text())
      .then(html => {
        document.getElementById('navbar-container').innerHTML = html;
      });

    // Load footer 
    fetch('footer.html')
      .then(response => response.text())
      .then(html => {
        document.getElementById('footer-container').innerHTML = html;
      });

    // Fade + stick animation
    const cards = document.querySelectorAll(".announcement-card");
    window.addEventListener("scroll", () => {
      cards.forEach((card, i) => {
        const rect = card.getBoundingClientRect();
        if(rect.top < window.innerHeight - 100){
          setTimeout(() => card.classList.add("show"), i * 200);
        }
      });
    });
  </script>
</body>
</html>
