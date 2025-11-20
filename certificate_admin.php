<?php
session_start();
include("Db.php");

// Check admin session
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Get admin info
$profileImage = 'images/admin1.jpg'; // default
$adminName = 'Admin';
if (isset($_SESSION['admin_id'])) {
    $adminId = intval($_SESSION['admin_id']);
    $adminRes = mysqli_query($conn,"SELECT name, profile_image FROM admins WHERE id=$adminId");
    if ($adminRes && mysqli_num_rows($adminRes) > 0) {
        $admin = mysqli_fetch_assoc($adminRes);
        $adminName = htmlspecialchars($admin['name']);
        if (!empty($admin['profile_image'])) {
            $profileImage = $admin['profile_image'];
        }
    }
}

// Handle profile image upload
if (isset($_POST['update_profile'])) {
    $imageName = $_FILES['profile_image']['name'];
    if ($imageName) {
        $target = "uploads/" . basename($imageName);
        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target)) {
            mysqli_query($conn, "UPDATE admins SET profile_image='$target' WHERE id=$adminId");
            $profileImage = $target;
        }
    }
}

// Handle delete certificate
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM certificates WHERE id=$id");
    header("Location: certificate_admin.php");
    exit();
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $id = intval($_POST['certificate_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE certificates SET status='$status' WHERE id=$id");
    header("Location: certificate_admin.php");
    exit();
}

// Fetch certificates
$result = mysqli_query($conn, "SELECT * FROM certificates ORDER BY created_at DESC");
if(!$result){
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Certificates</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* Sidebar */
body { font-family: 'Poppins', sans-serif; background: #f4f6fa; }
.sidebar { width: 250px; height: 100vh; background: linear-gradient(180deg,#cc0000,#003366); position: fixed; top:0; left:0; color:#fff; padding-top:20px; box-shadow:3px 0 10px rgba(0,0,0,0.2);}
.sidebar .logo { text-align:center; margin-bottom:30px; }
.sidebar .logo img { width:100px; border-radius:50%; border:3px solid #fff; cursor:pointer; }
.sidebar ul { list-style:none; padding:0; }
.sidebar ul li { margin:10px 0; }
.sidebar ul li a { display:flex; align-items:center; text-decoration:none; color:#fff; padding:12px 20px; border-radius:8px; transition:all 0.3s; }
.sidebar ul li a i { margin-right:12px; }
.sidebar ul li a:hover, .sidebar ul li a.active { background: rgba(255,255,255,0.2); color:#fff; }

/* Main Content */
.main-content { margin-left:250px; padding:30px; }
.dashboard-header { display:flex; justify-content:space-between; align-items:center; }
.dashboard-header h2 { font-weight:bold; color:#003366; }
.admin-profile { display:flex; align-items:center; cursor:pointer; }
.admin-profile img { width:45px; height:45px; border-radius:50%; border:2px solid #cc0000; margin-right:10px; }

/* Buttons */
.btn-update { background:#003366; color:#fff; border:none; padding:6px 12px; border-radius:6px; margin-top:5px; }
.btn-delete { background:#a60000; color:#fff; border:none; padding:6px 12px; border-radius:6px; margin-top:5px; }

/* Status badges */
.status-badge { padding:6px 12px; border-radius:20px; font-weight:bold; text-transform:uppercase; display:inline-block; font-size:0.85rem; box-shadow:0 0 8px rgba(0,0,0,0.4); }
.Pending { background: linear-gradient(90deg,#ff5e62,#ff9966); color:#fff; text-shadow:0 0 6px #ff9966; }
.Verified { background: linear-gradient(90deg,#36d1dc,#5b86e5); color:#fff; text-shadow:0 0 6px #5b86e5; }
.Approved { background: linear-gradient(90deg,#56ab2f,#a8e063); color:#111; text-shadow:0 0 6px #a8e063; }

/* Progress bar */
.progress-bar { width:100%; height:10px; background:rgba(255,255,255,0.1); border-radius:8px; overflow:hidden; margin-top:8px; }
.progress-fill { height:100%; border-radius:8px; transition:width 1s ease-in-out; }
.progress-fill.Pending { width:33%; background:#ff9966; }
.progress-fill.Verified { width:66%; background:#5b86e5; }
.progress-fill.Approved { width:100%; background:#56ab2f; }
table { background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.1); }

/* Modal */
.modal { display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; overflow:auto; background:rgba(0,0,0,0.5);}
.modal-content { background:#fff; margin:10% auto; padding:20px; border-radius:12px; width:300px; text-align:center; }
.close { color:#aaa; float:right; font-size:28px; font-weight:bold; cursor:pointer; }
.close:hover { color:#000; }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <div class="logo">
    <img src="images/logo.png" alt="Admin Logo">
    <h4>HEP Admin</h4></div>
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
    <h2>Manage Certificates</h2>
    <div class="admin-profile" onclick="openModal()">
      <img src="<?= $profileImage ?>" alt="Admin">
      <span><?= $adminName ?></span>
    </div>
  </div>
  <hr>

  <!-- Certificates Table -->
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Issuer</th>
        <th>Date Issued</th>
        <th>File</th>
        <th>Description</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['title']) ?></td>
        <td><?= htmlspecialchars($row['issuer']) ?></td>
        <td><?= $row['date_issued'] ?></td>
        <td><a href="<?= $row['file_path'] ?>" target="_blank">View</a></td>
        <td><?= htmlspecialchars($row['description']) ?></td>
        <td>
          <span class="status-badge <?= $row['status'] ?>"><?= $row['status'] ?></span>
          <div class="progress-bar">
            <div class="progress-fill <?= $row['status'] ?>"></div>
          </div>
        </td>
        <td>
          <form method="POST" style="display:inline-block;">
            <input type="hidden" name="certificate_id" value="<?= $row['id'] ?>">
            <select name="status" class="form-select form-select-sm mb-1">
              <option value="Pending" <?php if($row['status']=="Pending") echo "selected"; ?>>Pending</option>
              <option value="Verified" <?php if($row['status']=="Verified") echo "selected"; ?>>Verified</option>
              <option value="Approved" <?php if($row['status']=="Approved") echo "selected"; ?>>Approved</option>
            </select>
            <button type="submit" name="update_status" class="btn-update w-100">Update</button>
          </form>
          <a href="?delete=<?= $row['id'] ?>" class="btn-delete w-100 mt-1" onclick="return confirm('Delete this certificate?');">Delete</a>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<!-- Profile Image Modal -->
<div id="profileModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal()">&times;</span>
    <h4>Update Profile Image</h4>
    <form method="POST" enctype="multipart/form-data">
      <input type="file" name="profile_image" accept="image/*" required>
      <button type="submit" name="update_profile" class="btn-update mt-2">Upload</button>
    </form>
  </div>
</div>

<script>
function openModal(){ document.getElementById('profileModal').style.display='block'; }
function closeModal(){ document.getElementById('profileModal').style.display='none'; }
window.onclick = function(event){ 
  if(event.target == document.getElementById('profileModal')) closeModal();
}
</script>
</body>
</html>
