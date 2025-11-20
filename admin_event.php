<?php 
include 'db.php';
session_start();

// Check admin session
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Get admin info
$admin_id = $_SESSION['user_id'] ?? 0;
$admin = [
    'username' => 'Admin',
    'email' => 'admin@example.com',
    'image_path' => 'images/admin1.jpg'
];
if ($admin_id > 0) {
    $stmt = $conn->prepare("SELECT username, email, image_path FROM users WHERE id=? AND role='admin'");
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows > 0) {
        $admin = $res->fetch_assoc();
    }
    $stmt->close();
}

// ADD EVENT
if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $date = $_POST['event_date'];
    $type = $_POST['type'];

    $image = $_FILES['image']['name'];
    $target = "uploads/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    $conn->query("INSERT INTO events (title, description, event_date, image, type)
                  VALUES ('$title', '$desc', '$date', '$image', '$type')");
    header("Location: admin_event.php");
    exit;
}

// DELETE EVENT
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM events WHERE id=$id");
    header("Location: admin_event.php");
    exit;
}

// UPDATE EVENT
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $date = $_POST['event_date'];
    $type = $_POST['type'];

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "uploads/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $conn->query("UPDATE events SET title='$title', description='$desc', event_date='$date', image='$image', type='$type' WHERE id=$id");
    } else {
        $conn->query("UPDATE events SET title='$title', description='$desc', event_date='$date', type='$type' WHERE id=$id");
    }
    header("Location: admin_event.php");
    exit;
}

$result = $conn->query("SELECT * FROM events ORDER BY event_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Manage Events</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
body { font-family: 'Poppins', sans-serif; background: #f8f9fa; margin:0; }

/* Sidebar */
.sidebar {
    width: 250px;
    height: 100vh;
    background: linear-gradient(180deg, #cc0000, #003366);
    position: fixed;
    top: 0;
    left: 0;
    color: #fff;
    padding-top: 20px;
    box-shadow: 3px 0 10px rgba(0,0,0,0.2);
}
.sidebar .logo { text-align: center; margin-bottom: 30px; }
.sidebar .logo img { width: 100px; border-radius: 50%; border: 3px solid #fff; }
.sidebar ul { list-style: none; padding: 0; }
.sidebar ul li { margin: 10px 0; }
.sidebar ul li a {
    display: flex; align-items: center;
    text-decoration: none; color: #fff;
    padding: 12px 20px; border-radius: 8px; transition: all 0.3s;
}
.sidebar ul li a i { margin-right: 12px; }
.sidebar ul li a:hover, .sidebar ul li a.active { background: rgba(255,255,255,0.2); color: #fff; }

/* Main content */
.main-content { margin-left: 250px; padding: 30px; }

/* Dashboard Header - Minimalist White */
.dashboard-header {
    display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;
    background: #fff;
    padding: 20px 25px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    margin-bottom: 20px;
}
.dashboard-header h2 { font-weight: bold; color: #003366; }
.admin-profile {
    display: flex;
    align-items: center;
    gap: 10px;
}
.admin-profile img {
    width: 55px; height: 55px;
    border-radius: 50%;
    border: 2px solid #003366;
    object-fit: cover;
    cursor: pointer;
    transition: transform 0.2s;
}
.admin-profile img:hover { transform: scale(1.1); }

/* Event grid */
.event-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px,1fr)); gap: 20px; margin-top: 20px; }
.event-card {
    background: #fff;
    border-radius: 12px;
    padding: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
.event-card img { width: 100%; height: 180px; object-fit: cover; border-radius: 8px; margin-bottom: 10px; }
.event-card h3 { margin: 0; color: #003366; }
.event-card p { margin: 5px 0; }

/* Add / Edit / Delete Buttons */
.event-card .btn-del { background:#a60000; color:#fff; padding:6px 12px; border-radius:6px; text-decoration:none; display:inline-block; margin-top:5px; }
.event-card .btn-del:hover { background:#cc0000; }

.event-form, .edit-form {
    background: #f9f9f9;
    padding: 15px;
    border-radius: 10px;
    box-shadow: inset 0 2px 5px rgba(0,0,0,0.05);
    margin-top: 10px;
}

.event-form input, .event-form textarea, .event-form select,
.edit-form input, .edit-form textarea, .edit-form select {
    width: 100%;
    padding: 8px 10px;
    margin-bottom: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 0.95rem;
    box-sizing: border-box;
}

.event-form textarea, .edit-form textarea { resize: vertical; min-height: 60px; }
.edit-form select, .event-form select { cursor: pointer; }

.event-form button, .edit-form button {
    background: #003366;
    color: #fff;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    font-weight: 500;
    cursor: pointer;
    transition: 0.3s;
}
.event-form button:hover, .edit-form button:hover { background:#002244; }

.button-group { display:flex; justify-content:flex-end; gap:8px; margin-top:5px; }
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
    <h2>Manage HEP Events</h2>
    <div class="admin-profile">
      <img src="<?= htmlspecialchars($admin['image_path']) ?>" alt="Admin" data-bs-toggle="modal" data-bs-target="#updateModal">
      <div>
          <span class="fw-bold"><?= htmlspecialchars($admin['username']) ?></span><br>
          <small><?= htmlspecialchars($admin['email']) ?></small>
      </div>
    </div>
  </div>

  <!-- Add Event Form -->
  <form method="POST" enctype="multipart/form-data" class="event-form">
    <input type="text" name="title" placeholder="Event Title" required>
    <textarea name="description" placeholder="Event Description"></textarea>
    <input type="date" name="event_date" required>
    <select name="type">
      <option value="upcoming">Upcoming</option>
      <option value="past">Past</option>
    </select>
    <input type="file" name="image" required>
    <button type="submit" name="add">Add Event</button>
  </form>

  <hr>

  <!-- Event List -->
  <div class="event-grid">
    <?php while ($row = $result->fetch_assoc()): ?>
      <div class="event-card">
        <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['title']; ?>">
        <h3><?php echo $row['title']; ?></h3>
        <p><?php echo $row['description']; ?></p>
        <p><strong>Date:</strong> <?php echo $row['event_date']; ?></p>
        <p><strong>Type:</strong> <?php echo ucfirst($row['type']); ?></p>

        <!-- Edit Form -->
        <form method="POST" enctype="multipart/form-data" class="edit-form">
          <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
          <input type="text" name="title" value="<?php echo $row['title']; ?>">
          <textarea name="description"><?php echo $row['description']; ?></textarea>
          <input type="date" name="event_date" value="<?php echo $row['event_date']; ?>">
          <select name="type">
            <option value="upcoming" <?php if($row['type']=='upcoming') echo 'selected'; ?>>Upcoming</option>
            <option value="past" <?php if($row['type']=='past') echo 'selected'; ?>>Past</option>
          </select>
          <input type="file" name="image">
          <div class="button-group">
            <button type="submit" name="update">Update</button>
            <a href="admin_event.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this event?')" class="btn-del">Delete</a>
          </div>
        </form>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<!-- Update Admin Modal -->
<div class="modal fade" id="updateModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="admin_updatepp.php" method="POST" enctype="multipart/form-data" class="modal-content p-4">
      <div class="modal-header border-0">
        <h5 class="modal-title">Update Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body d-flex flex-column gap-3">
        <label>Username</label>
        <input type="text" name="username" value="<?= htmlspecialchars($admin['username']) ?>" required class="form-control">
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($admin['email']) ?>" required class="form-control">
        <label>Profile Image</label>
        <input type="file" name="image" accept="image/*" class="form-control">
      </div>
      <div class="modal-footer border-0">
        <button type="submit" class="btn btn-primary">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
