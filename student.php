<?php
session_start();
$conn = new mysqli("localhost", "root", "", "Hep_website");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- Handle File Upload ---
function uploadImage($file) {
    if (isset($file) && $file['error'] == 0) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        $filename = uniqid() . "_" . basename($file['name']);
        $targetFile = $targetDir . $filename;
        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            return $targetFile;
        }
    }
    return null;
}

// --- ADD User ---
if (isset($_POST['add'])) {
    $id = $_POST['id'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $course = $_POST['course'] ?? '';
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $image_path = uploadImage($_FILES['image']);

    $conn->query("INSERT INTO users (id, username, email, password, course, role, image_path) 
                  VALUES ('$id', '$username', '$email', '$password', '$course', '$role', '$image_path')");
    header("Location: student.php");
    exit;
}

// --- DELETE User ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id='$id'");
    header("Location: student.php?msg=deleted");
    exit;
}

// --- EDIT User ---
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $course = $_POST['course'] ?? '';
    $role = $_POST['role'];

    $sql = "UPDATE users SET username='$username', email='$email', course='$course', role='$role'";

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql .= ", password='$password'";
    }

    $image_path = uploadImage($_FILES['image']);
    if ($image_path) {
        $sql .= ", image_path='$image_path'";
    }

    $sql .= " WHERE id='$id'";
    $conn->query($sql);
    header("Location: student.php");
    exit;
}

// --- Fetch Users ---
$result = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>HEP Admin - Manage Students</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body { font-family: 'Poppins', sans-serif; background: #f4f6fa; margin: 0; }
.sidebar { width: 250px; height: 100vh; background: linear-gradient(180deg, #cc0000, #003366); position: fixed; top: 0; left: 0; color: #fff; padding-top: 20px; box-shadow: 3px 0 10px rgba(0,0,0,0.2); }
.sidebar .logo { text-align: center; margin-bottom: 30px; }
.sidebar .logo img { width: 100px; border-radius: 50%; border: 3px solid #fff; }
.sidebar ul { list-style: none; padding: 0; }
.sidebar ul li { margin: 10px 0; }
.sidebar ul li a { display: flex; align-items: center; text-decoration: none; color: #fff; padding: 12px 20px; border-radius: 8px; transition: all 0.3s; }
.sidebar ul li a i { margin-right: 12px; }
.sidebar ul li a:hover, .sidebar ul li a.active { background: rgba(255,255,255,0.2); color: #fff; }
.main-content { margin-left: 250px; padding: 30px; }
.dashboard-header { display: flex; justify-content: space-between; align-items: center; }
.dashboard-header h2 { font-weight: bold; color: #003366; }
.admin-profile img { width: 45px; height: 45px; border-radius: 50%; border: 2px solid #cc0000; margin-right: 10px; }
.btn-add { background: #cc0000; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; }
.btn-edit { background: #003366; color: #fff; border: none; padding: 6px 12px; border-radius: 6px; }
.btn-delete { background: #a60000; color: #fff; border: none; padding: 6px 12px; border-radius: 6px; }
.btn-track { background: #0066cc; color: #fff; border: none; padding: 6px 12px; border-radius: 6px; }
table { background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
td img { width: 50px; height:50px; border-radius:50%; object-fit:cover; }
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
    <li><a href="student.php" class="active"><i class="fas fa-users"></i> Students</a></li>
    <li><a href="calendar_admin.php"><i class="fas fa-calendar-alt"></i> Calendar</a></li>
    <li><a href="certificate_admin.php"><i class="fas fa-award"></i> Certificates</a></li>
    <li><a href="clubs_admin.php"><i class="fas fa-building-columns"></i> Clubs</a></li>
    <li><a href="admin_event.php"><i class="fas fa-calendar-check"></i> Events</a></li>
    <li><a href="login.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  </ul>
</div>

<!-- Main Content -->
<div class="main-content">
  <div class="dashboard-header">
    <h2>Manage Students</h2>
    <div class="admin-profile">
      <img src="images/admin1.jpg" alt="Admin">
      <span>Admin</span>
    </div>
  </div>
  <hr>

  <!-- Add User Form -->
  <form method="POST" enctype="multipart/form-data" class="mb-4 d-flex gap-2 flex-wrap">
    <input type="text" name="id" placeholder="Student ID" required class="form-control" style="max-width:120px;">
    <input type="text" name="username" placeholder="Username" required class="form-control" style="max-width:150px;">
    <input type="email" name="email" placeholder="Email" required class="form-control" style="max-width:200px;">
    <input type="text" name="course" placeholder="Course" class="form-control" style="max-width:150px;">
    <input type="file" name="image" class="form-control" style="max-width:180px;">
    <input type="password" name="password" placeholder="Password" required class="form-control" style="max-width:150px;">
    <select name="role" class="form-select" style="max-width:100px;">
      <option value="student">Student</option>
      <option value="admin">Admin</option>
    </select>
    <button type="submit" name="add" class="btn-add">➕ Add</button>
  </form>

  <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
    <div class="alert alert-success">✅ User deleted successfully.</div>
  <?php endif; ?>

  <!-- Users Table -->
  <table class="table table-striped align-middle">
    <thead class="table-dark">
      <tr>
        <th>Profile</th>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>Course</th>
        <th>Role</th>
        <th>Created</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><img src="<?= htmlspecialchars($row['image_path'] ?: 'images/default_user.png') ?>" alt="Profile"></td>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['username']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['course']) ?></td>
        <td><?= ucfirst($row['role']) ?></td>
        <td><?= $row['created_at'] ?></td>
        <td>
          <button type="button" onclick="openEditModal('<?= $row['id'] ?>','<?= addslashes($row['username']) ?>','<?= addslashes($row['email']) ?>','<?= addslashes($row['course']) ?>','<?= $row['role'] ?>')" class="btn-edit btn-sm">✏️ Edit</button>
          <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')" class="btn-delete btn-sm">🗑️ Delete</a>
          <a href="tracking_admin.php?id=<?= $row['id'] ?>" class="btn-track btn-sm">🔍 Track</a>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<!-- Edit Modal -->
<div id="editModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); justify-content:center; align-items:center;">
  <div style="background:#fff; padding:20px; border-radius:10px; width:400px;">
    <h4>Edit User</h4>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="id" id="edit-id">
      <input type="text" name="username" id="edit-username" class="form-control mb-2" required>
      <input type="email" name="email" id="edit-email" class="form-control mb-2" required>
      <input type="text" name="course" id="edit-course" class="form-control mb-2">
      <input type="file" name="image" class="form-control mb-2">
      <input type="password" name="password" placeholder="New Password (optional)" class="form-control mb-2">
      <select name="role" id="edit-role" class="form-select mb-2">
        <option value="student">Student</option>
        <option value="admin">Admin</option>
      </select>
      <button type="submit" name="edit" class="btn btn-success">✅ Update</button>
      <button type="button" onclick="closeEditModal()" class="btn btn-secondary">❌ Cancel</button>
    </form>
  </div>
</div>

<script>
function openEditModal(id, username, email, course, role) {
  document.getElementById("edit-id").value = id;
  document.getElementById("edit-username").value = username;
  document.getElementById("edit-email").value = email;
  document.getElementById("edit-course").value = course;
  document.getElementById("edit-role").value = role;
  document.getElementById("editModal").style.display = "flex";
}
function closeEditModal() {
  document.getElementById("editModal").style.display = "none";
}
</script>
</body>
</html>
