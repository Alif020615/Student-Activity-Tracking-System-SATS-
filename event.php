<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>HEP Events</title>
  <link rel="stylesheet" href="event.css">
</head>
<body>

  <div id="navbar-container"></div>

  <div class="header">
    <h1>HEP Events & Activities</h1>
    <p>Discover the latest and upcoming programs organized by HEP</p>
  </div>

  <!-- Past Events -->
  <section>
    <h2>Past Events</h2>
    <div class="row">
      <?php
        $past = $conn->query("SELECT * FROM events WHERE type='past' ORDER BY event_date DESC");
        while ($row = $past->fetch_assoc()):
      ?>
        <div class="column">
          <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['title']; ?>">
          <p><strong><?php echo $row['title']; ?></strong><br><?php echo $row['event_date']; ?></p>
        </div>
      <?php endwhile; ?>
    </div>
  </section>

  <hr>

  <!-- Upcoming Events -->
  <section>
    <h2>Upcoming Events</h2>
    <div class="row">
      <?php
        $upcoming = $conn->query("SELECT * FROM events WHERE type='upcoming' ORDER BY event_date ASC");
        while ($row = $upcoming->fetch_assoc()):
      ?>
        <div class="column">
          <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['title']; ?>">
          <p><strong><?php echo $row['title']; ?></strong><br><?php echo $row['event_date']; ?></p>
        </div>
      <?php endwhile; ?>
    </div>
  </section>

  <div id="footer-container"></div>

  <script>
    fetch('navbar.html').then(r=>r.text()).then(h=>document.getElementById('navbar-container').innerHTML=h);
    fetch('footer.html').then(r=>r.text()).then(h=>document.getElementById('footer-container').innerHTML=h);
  </script>
</body>
</html>
