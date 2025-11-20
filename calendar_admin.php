<?php
session_start();
include("Db.php");

// Check admin session
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Admin info (adjust according to your session)
$admin = [
    'username' => 'Admin',
    'email' => 'admin@example.com',
    'image_path' => 'images/admin1.jpg'
];

// Handle new note submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_note'])) {
    $note = mysqli_real_escape_string($conn, $_POST['note']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $color = mysqli_real_escape_string($conn, $_POST['color']);
    $important = isset($_POST['important']) ? 1 : 0;

    mysqli_query($conn, "INSERT INTO admin_notes (note, date, color, important) VALUES ('$note', '$date', '$color', $important)");
}

// Fetch all notes
$notes = [];
$res = mysqli_query($conn, "SELECT * FROM admin_notes");
while($row = mysqli_fetch_assoc($res)) {
    $notes[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Sticky Notes Calendar</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body { margin:0; font-family:'Poppins', sans-serif; background:#f8f9fa; }

/* Sidebar */
.sidebar { width:250px; height:100vh; background:linear-gradient(180deg,#cc0000,#003366); position:fixed; top:0; left:0; color:#fff; padding-top:20px; box-shadow:3px 0 10px rgba(0,0,0,0.2); }
.sidebar .logo { text-align:center; margin-bottom:30px; }
.sidebar .logo img { width:100px; border-radius:50%; border:3px solid #fff; }
.sidebar ul { list-style:none; padding:0; }
.sidebar ul li { margin:10px 0; }
.sidebar ul li a { display:flex; align-items:center; text-decoration:none; color:#fff; padding:12px 20px; border-radius:8px; transition:all 0.3s; }
.sidebar ul li a i { margin-right:12px; }
.sidebar ul li a:hover, .sidebar ul li a.active { background: rgba(255,255,255,0.2); color:#fff; }

/* Main Content */
.main-content { margin-left:250px; padding:30px; }

/* Dashboard Header - Minimalist White */
.dashboard-header {
    display:flex; justify-content:space-between; align-items:center; flex-wrap: wrap;
    background: #fff;
    padding: 20px 25px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    margin-bottom: 20px;
}
.dashboard-header h2 { font-weight:bold; color:#003366; }
.admin-profile {
    display:flex;
    align-items:center;
    gap:10px;
}
.admin-profile img {
    width:55px; height:55px;
    border-radius:50%;
    border:2px solid #003366;
    object-fit:cover;
    cursor:pointer;
    transition: transform 0.2s;
}
.admin-profile img:hover { transform: scale(1.1); }

/* Add Note Form */
.add-note-form {
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.05);
    margin-bottom:20px;
}
.add-note-form input, .add-note-form textarea, .add-note-form select {
    width:100%;
    padding:10px;
    margin-bottom:10px;
    border-radius:8px;
    border:1px solid #ccc;
}
.add-note-form button {
    background: #003366;
    color:#fff;
    border:none;
    padding:10px 20px;
    font-weight:bold;
    border-radius:8px;
    cursor:pointer;
    transition:0.3s;
}
.add-note-form button:hover { background:#002244; transform: scale(1.05); }

/* Calendar Grid */
.calendar { display:grid; grid-template-columns: repeat(7, 1fr); gap:10px; }
.day { background:#fff; border-radius:12px; min-height:100px; padding:10px; position:relative; transition: transform 0.3s; cursor:pointer; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
.day:hover { transform:translateY(-3px) scale(1.02); }
.day-number { font-weight:bold; margin-bottom:5px; }

/* Notes */
.note { padding:8px; border-radius:10px; margin-bottom:5px; color:#111; cursor:pointer; transition:all 0.3s; box-shadow:0 3px 6px rgba(0,0,0,0.2); }
.note:hover { transform:scale(1.05); box-shadow:0 5px 12px rgba(0,0,0,0.3); }
.important-badge { background:red; color:#fff; font-size:10px; padding:2px 6px; border-radius:6px; font-weight:bold; }

</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <div class="logo">
    <img src="images/logo.png" alt="Admin Logo">
    <h4>HEP Admin</h4>
  </div>
 <ul>
    <li><a href="Admin_dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
    <li><a href="announcement_admin.php"><i class="fas fa-bullhorn"></i> Announcements</a></li>
    <li><a href="student.php"><i class="fas fa-users"></i> Students</a></li>
    <li><a href="calendar_admin.php"><i class="fas fa-calendar-alt"></i> Calendar</a></li>
    <li><a href="certificate_admin.php"><i class="fas fa-award"></i> Certificates</a></li>
    <li><a href="clubs_admin.php"><i class="fas fa-building-columns"></i> Clubs</a></li>
    <li><a href="admin_event.php" class="active"><i class="fas fa-calendar-check"></i> Events</a></li>
    <li><a href="login.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  </ul>
</div>

<!-- Main Content -->
<div class="main-content">
  <div class="dashboard-header">
    <h2>Admin Sticky Notes Calendar</h2>
    <div class="admin-profile">
      <img src="<?= htmlspecialchars($admin['image_path']) ?>" alt="Admin">
      <div>
        <span class="fw-bold"><?= htmlspecialchars($admin['username']) ?></span><br>
        <small><?= htmlspecialchars($admin['email']) ?></small>
      </div>
    </div>
  </div>

  <!-- Add Note Form -->
  <div class="add-note-form">
    <h5>Add Sticky Note / Reminder</h5>
    <form method="POST">
      <input type="date" name="date" required>
      <textarea name="note" placeholder="Your note..." required></textarea>
      <select name="color">
        <option value="#fffa65">Yellow</option>
        <option value="#ff6b6b">Red</option>
        <option value="#6bc1ff">Blue</option>
        <option value="#6bff95">Green</option>
      </select>
      <label><input type="checkbox" name="important"> Important / Countdown</label>
      <button type="submit" name="add_note">Add Note</button>
    </form>
  </div>

  <!-- Calendar Grid -->
  <div class="calendar">
    <?php
    $daysInMonth = date('t');
    $today = date('Y-m-d');
    for ($d = 1; $d <= $daysInMonth; $d++) {
        $dateStr = date('Y-m-') . sprintf("%02d", $d);
        echo "<div class='day'>";
        echo "<div class='day-number'>$d</div>";
        // Notes for this day
        foreach ($notes as $n) {
            if ($n['date'] == $dateStr) {
                $importantBadge = $n['important'] ? "<span class='important-badge'>!</span>" : "";
                echo "<div class='note' style='background:{$n['color']}' title='".htmlspecialchars($n['note'])."'>$importantBadge ".htmlspecialchars($n['note'])."</div>";
            }
        }
        echo "</div>";
    }
    ?>
  </div>

</div>
</body>
</html>
