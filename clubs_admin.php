<?php
session_start();
$conn = new mysqli("localhost", "root", "", "Hep_website");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- ADD CLUB ---
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $category = $_POST['category'];

    // Handle image upload
    $imagePath = "";
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/clubs/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $imageName;
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        $allowedTypes = ['jpg','jpeg','png','gif','webp'];
        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                $imagePath = $targetFile;
            }
        }
    }

    $conn->query("INSERT INTO clubs (name, description, category, image) 
                  VALUES ('$name','$desc','$category','$imagePath')");
    header("Location: clubs_admin.php");
}

// --- DELETE CLUB ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM clubs WHERE id=$id");
    header("Location: clubs_admin.php");
}

// --- EDIT CLUB ---
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $category = $_POST['category'];
    $imagePath = $_POST['current_image'];

    // If new image uploaded, replace
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/clubs/";
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $imageName;
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        $allowedTypes = ['jpg','jpeg','png','gif','webp'];
        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                $imagePath = $targetFile;
            }
        }
    }

    $conn->query("UPDATE clubs SET name='$name', description='$desc', category='$category', image='$imagePath' WHERE id=$id");
    header("Location: clubs_admin.php");
}

// --- FETCH CLUBS ---
$clubs = $conn->query("SELECT * FROM clubs ORDER BY id DESC");
$registrations = $conn->query("
    SELECT r.id, r.matric_no, r.email, r.user_id, u.username, c.name AS club_name
    FROM club_registrations r
    JOIN users u ON r.user_id = u.id
    JOIN clubs c ON r.club_id = c.id
    ORDER BY r.id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>HEP Admin - Manage Students</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body { font-family: 'Poppins', sans-serif; background: #f4f6fa; }
    .sidebar { width: 250px; height: 100vh; background: linear-gradient(180deg, #cc0000, #003366);
               position: fixed; top: 0; left: 0; color: #fff; padding-top: 20px; box-shadow: 3px 0 10px rgba(0,0,0,0.2); }
    .sidebar .logo { text-align: center; margin-bottom: 30px; }
    .sidebar .logo img { width: 100px; border-radius: 50%; border: 3px solid #fff; }
    .sidebar ul { list-style: none; padding: 0; }
    .sidebar ul li { margin: 10px 0; }
    .sidebar ul li a { display: flex; align-items: center; text-decoration: none; color: #fff;
                       padding: 12px 20px; border-radius: 8px; transition: all 0.3s; }
    .sidebar ul li a i { margin-right: 12px; }
    .sidebar ul li a:hover, .sidebar ul li a.active { background: rgba(255,255,255,0.2); color: #fff; }
    .main-content { margin-left: 250px; padding: 30px; }
    .dashboard-header { display: flex; justify-content: space-between; align-items: center; }
    .dashboard-header h2 { font-weight: bold; color: #003366; }
    .admin-profile img { width: 45px; height: 45px; border-radius: 50%; border: 2px solid #cc0000; margin-right: 10px; }
    .btn-add { background: #cc0000; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; }
    .btn-edit { background: #003366; color: #fff; border: none; padding: 6px 12px; border-radius: 6px; }
    .btn-delete { background: #a60000; color: #fff; border: none; padding: 6px 12px; border-radius: 6px; }
    table { background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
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
    <h2>Manage Clubs</h2>
    <div class="admin-profile">
      <img src="images/admin1.jpg" alt="Admin">
      <span>Admin</span>
    </div>
  </div>
  <hr>

  <!-- Add Club Form -->
  <form method="POST" enctype="multipart/form-data" class="row g-2 mb-4">
    <div class="col-md-2"><input type="text" name="name" placeholder="Club Name" class="form-control" required></div>
    <div class="col-md-3"><input type="text" name="description" placeholder="Description" class="form-control" required></div>
    <div class="col-md-2">
      <select name="category" class="form-control" required>
        <option value="">Select Category</option>
        <option value="Sports">Sports</option>
        <option value="Art">Art</option>
        <option value="Lifestyle">Lifestyle</option>
      </select>
    </div>
    <div class="col-md-3"><input type="file" name="image" class="form-control" accept="image/*"></div>
    <div class="col-md-2"><button type="submit" name="add" class="btn btn-primary w-100">➕ Add Club</button></div>
  </form>

  <!-- Clubs Table -->
  <h4>Available Clubs</h4>
  <table class="table table-bordered bg-white">
    <thead class="table-dark">
      <tr><th>ID</th><th>Name</th><th>Description</th><th>Category</th><th>Image</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php while ($club = $clubs->fetch_assoc()) { ?>
      <tr>
        <td><?= $club['id'] ?></td>
        <td><?= $club['name'] ?></td>
        <td><?= $club['description'] ?></td>
        <td><span class="badge bg-info text-dark"><?= $club['category'] ?></span></td>
        <td>
          <?php if ($club['image']) { ?>
            <img src="<?= $club['image'] ?>" width="80">
          <?php } else { echo "No Image"; } ?>
        </td>
        <td>
          <!-- Edit form -->
          <form method="POST" enctype="multipart/form-data" style="display:inline-block;">
            <input type="hidden" name="id" value="<?= $club['id'] ?>">
            <input type="hidden" name="name" value="<?= $club['name'] ?>">
            <input type="hidden" name="description" value="<?= $club['description'] ?>">
            <input type="hidden" name="current_image" value="<?= $club['image'] ?>">
            <input type="hidden" name="category" value="<?= $club['category'] ?>">
            <input type="file" name="image" accept="image/*" class="form-control mb-1">
            <button type="submit" name="edit" class="btn btn-sm btn-warning">✏️ Save Edit</button>
          </form>
          <a href="?delete=<?= $club['id'] ?>" onclick="return confirm('Delete this club?')" class="btn btn-sm btn-danger">🗑️ Delete</a>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>

  <!-- Club Registrations -->
  <h4 class="mt-5">Student Club Registrations</h4>
  <table class="table table-bordered bg-white">
    <thead class="table-secondary">
      <tr><th>#</th><th>Student</th><th>Matric No</th><th>Email</th><th>Club</th></tr>
    </thead>
    <tbody>
      <?php while ($reg = $registrations->fetch_assoc()) { ?>
      <tr>
        <td><?= $reg['id'] ?></td>
        <td><?= $reg['username'] ?></td>
        <td><?= $reg['matric_no'] ?></td>
        <td><?= $reg['email'] ?></td>
        <td><?= $reg['club_name'] ?></td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
</body>
</html>
