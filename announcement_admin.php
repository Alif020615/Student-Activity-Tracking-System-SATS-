<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "hep_website");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get admin info (replace with your session data if available)
$admin = [
    'username' => 'Admin',
    'email' => 'admin@example.com',
    'image_path' => 'images/admin1.jpg'
];

// Add Announcement
if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $date = $_POST['date'];
    $image = $_FILES['image']['name'];

    if ($image) {
        $target = "uploads/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    } else {
        $image = null;
    }

    $sql = "INSERT INTO announcements (title, content, image, date) 
            VALUES ('$title', '$content', '$image', '$date')";
    $conn->query($sql);
    header("Location: announcement_admin.php");
    exit;
}

// Delete Announcement
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM announcements WHERE id=$id");
    header("Location: announcement_admin.php");
    exit;
}

// Edit Announcement
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $date = $_POST['date'];
    $image = $_FILES['image']['name'];

    if ($image) {
        $target = "uploads/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $sql = "UPDATE announcements 
                SET title='$title', content='$content', image='$image', date='$date' 
                WHERE id=$id";
    } else {
        $sql = "UPDATE announcements 
                SET title='$title', content='$content', date='$date' 
                WHERE id=$id";
    }

    $conn->query($sql);
    header("Location: announcement_admin.php");
    exit;
}

// Fetch announcements
$result = $conn->query("SELECT * FROM announcements ORDER BY date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Manage Announcements</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

/* Forms */
.announcement-form input, .announcement-form textarea, .announcement-form button {
    width: 100%;
    padding: 10px;
    margin-bottom: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    box-sizing: border-box;
}
.announcement-form button {
    background: #003366;
    color: #fff;
    border: none;
    cursor: pointer;
}
.announcement-form button:hover { background: #002244; }

/* Table */
.announcement-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}
.announcement-table th, .announcement-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}
.announcement-table th { background: #003366; color: #fff; }
.announcement-table tr:hover { background: #f1f1f1; }

/* Buttons */
.btn-edit, .btn-delete, .btn-update {
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none;
    border: none;
    cursor: pointer;
}
.btn-edit { background: #0066cc; color: #fff; }
.btn-edit:hover { background: #004080; }
.btn-delete { background: #a60000; color: #fff; }
.btn-delete:hover { background: #cc0000; }
.btn-update { background: #003366; color: #fff; }
.btn-update:hover { background: #002244; }

/* Modal */
.modal { display: none; position: fixed; z-index: 100; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4); }
.modal-content { background: #fff; margin: 10% auto; padding: 20px; border-radius: 12px; width: 400px; position: relative; }
.close { position: absolute; top: 10px; right: 15px; font-size: 24px; cursor: pointer; color: #003366; }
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
    <h2>Manage Announcements</h2>
    <div class="admin-profile">
      <img src="<?= htmlspecialchars($admin['image_path']) ?>" alt="Admin">
      <div>
        <span class="fw-bold"><?= htmlspecialchars($admin['username']) ?></span><br>
        <small><?= htmlspecialchars($admin['email']) ?></small>
      </div>
    </div>
  </div>

  <!-- Add Form -->
  <form method="POST" enctype="multipart/form-data" class="announcement-form">
    <input type="text" name="title" placeholder="Announcement Title" required>
    <textarea name="content" placeholder="Announcement Content" required></textarea>
    <input type="date" name="date" required>
    <input type="file" name="image">
    <button type="submit" name="add">➕ Add Announcement</button>
  </form>

  <!-- Announcements Table -->
  <table class="announcement-table">
    <thead>
      <tr>
        <th>Title</th>
        <th>Content</th>
        <th>Date</th>
        <th>Image</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?= htmlspecialchars($row['title']); ?></td>
        <td><?= htmlspecialchars($row['content']); ?></td>
        <td><?= $row['date']; ?></td>
        <td>
          <?php if ($row['image']) { ?>
            <img src="uploads/<?= $row['image']; ?>" width="80">
          <?php } ?>
        </td>
        <td>
          <button onclick="openEditModal(<?= $row['id']; ?>, '<?= addslashes($row['title']); ?>', '<?= addslashes($row['content']); ?>', '<?= $row['date']; ?>')" class="btn-edit">✏️ Edit</button>
          <a href="?delete=<?= $row['id']; ?>" onclick="return confirm('Delete this announcement?')" class="btn-delete">🗑️ Delete</a>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal">
  <div class="modal-content">
    <span onclick="closeEditModal()" class="close">&times;</span>
    <h2>Edit Announcement</h2>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="id" id="edit-id">
      <input type="text" name="title" id="edit-title" required>
      <textarea name="content" id="edit-content" required></textarea>
      <input type="date" name="date" id="edit-date" required>
      <input type="file" name="image">
      <button type="submit" name="edit" class="btn-update">✅ Update</button>
    </form>
  </div>
</div>

<script>
function openEditModal(id, title, content, date) {
  document.getElementById("edit-id").value = id;
  document.getElementById("edit-title").value = title;
  document.getElementById("edit-content").value = content;
  document.getElementById("edit-date").value = date;
  document.getElementById("editModal").style.display = "block";
}
function closeEditModal() {
  document.getElementById("editModal").style.display = "none";
}
</script>
</body>
</html>
