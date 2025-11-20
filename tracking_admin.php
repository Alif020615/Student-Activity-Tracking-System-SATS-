<?php
session_start();
$conn = new mysqli("localhost", "root", "", "Hep_website");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check admin session
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Get student ID as string
$student_id = $_GET['id'] ?? '';
if (empty($student_id)) {
    echo "Invalid student ID.";
    exit();
}

// Escape input for safety
$student_id_esc = $conn->real_escape_string($student_id);

// Fetch student info
$student_result = $conn->query("SELECT * FROM users WHERE id='$student_id_esc'");
if (!$student_result || $student_result->num_rows == 0) {
    echo "Student not found.";
    exit();
}
$student = $student_result->fetch_assoc();

// Fetch certificates
$certificates = $conn->query("SELECT * FROM certificates WHERE user_id='$student_id_esc' ORDER BY created_at DESC");
$cert_count = ($certificates) ? $certificates->num_rows : 0;

// Fetch club registrations
$clubs = $conn->query("
    SELECT r.*, c.name AS club_name
    FROM club_registrations r
    JOIN clubs c ON r.club_id = c.id
    WHERE r.user_id='$student_id_esc'
    ORDER BY r.created_at DESC
");
$club_count = ($clubs) ? $clubs->num_rows : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Tracking - <?= htmlspecialchars($student['username']) ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
  font-family: 'Poppins', sans-serif;
  background: #f4f6fa;
}
.sidebar {
  width: 250px;
  height: 100vh;
  background: linear-gradient(180deg, #cc0000, #003366);
  position: fixed;
  top: 0; left: 0;
  color: #fff;
  padding-top: 20px;
  box-shadow: 3px 0 10px rgba(0,0,0,0.2);
}
.sidebar .logo {
  text-align: center;
  margin-bottom: 30px;
}
.sidebar .logo img {
  width: 90px;
  height: 90px;
  border-radius: 50%;
  border: 3px solid #fff;
  object-fit: cover;
}
.sidebar ul {
  list-style: none;
  padding: 0;
}
.sidebar ul li {
  margin: 10px 0;
}
.sidebar ul li a {
  display: flex;
  align-items: center;
  text-decoration: none;
  color: #fff;
  padding: 12px 20px;
  border-radius: 8px;
  transition: all 0.3s;
}
.sidebar ul li a i {
  margin-right: 12px;
}
.sidebar ul li a:hover, .sidebar ul li a.active {
  background: #004c99;
  color: #fff;
}
.main-content {
  margin-left: 250px;
  padding: 30px;
}
.dashboard-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.dashboard-header h2 {
  font-weight: bold;
  color: #003366;
}
.admin-profile img {
  width: 45px;
  height: 45px;
  border-radius: 50%;
  border: 2px solid #cc0000;
  margin-right: 10px;
  object-fit: cover;
}
.student-img {
  width: 110px;
  height: 110px;
  border-radius: 10px;
  border: 3px solid #003366;
  object-fit: cover;
  box-shadow: 0 3px 8px rgba(0,0,0,0.3);
}
.status-badge {
  padding: 6px 12px;
  border-radius: 20px;
  font-weight: bold;
  text-transform: uppercase;
  font-size: 0.85rem;
  display:inline-block;
  box-shadow:0 0 8px rgba(0,0,0,0.4);
}
.Pending {background: #ff9966; color:#fff;}
.Verified {background: #5b86e5; color:#fff;}
.Approved {background: #56ab2f; color:#111;}
table {
  background: #fff;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
td img {
  max-width: 80px;
  border-radius: 8px;
}
.btn-back {
  background-color: #003366;
  color: white;
  transition: 0.3s;
}
.btn-back:hover {
  background-color: #0059b3;
  color: #fff;
}
.card h5 {
  color: #cc0000;
  font-weight: bold;
}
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
    <li><a href="admin_event.php"><i class="fas fa-calendar-check"></i> Events</a></li>
    <li><a href="login.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  </ul>
</div>

<!-- Main Content -->
<div class="main-content">
  <div class="dashboard-header">
    <h2>Tracking Student: <?= htmlspecialchars($student['username']) ?></h2>
    <div class="admin-profile d-flex align-items-center">
      <img src="images/admin1.jpg" alt="Admin">
      <span>Admin</span>
    </div>
  </div>
  <hr>

  <!-- Student Info -->
  <div class="card mb-4 shadow-sm">
    <div class="card-body">
      <h5>Student Info</h5>
      <div class="d-flex align-items-center mb-3">
        <img src="<?= htmlspecialchars($student['image_path'] ?: 'images/default_user.png') ?>" alt="Student Image" class="student-img me-3">
        <div>
          <p><strong>ID:</strong> <?= htmlspecialchars($student['id']) ?></p>
          <p><strong>Email:</strong> <?= htmlspecialchars($student['email']) ?></p>
          <p><strong>Course:</strong> <?= htmlspecialchars($student['course'] ?? 'N/A') ?></p>
          <p><strong>Role:</strong> <?= ucfirst($student['role']) ?></p>
          <p><strong>Joined:</strong> <?= $student['created_at'] ?></p>
        </div>
      </div>
    </div>
  </div>

  <!-- Club Registrations -->
  <div class="card mb-4 shadow-sm">
    <div class="card-body">
      <h5>Club Registrations (Total: <?= $club_count ?>)</h5>
      <?php if($club_count > 0) { ?>
      <table class="table table-bordered align-middle table-hover">
        <thead class="table-primary">
          <tr>
            <th>#</th>
            <th>Matric No</th>
            <th>Email</th>
            <th>Club Name</th>
            <th>Date Registered</th>
          </tr>
        </thead>
        <tbody>
        <?php while($club = $clubs->fetch_assoc()) { ?>
          <tr>
            <td><?= $club['id'] ?></td>
            <td><?= htmlspecialchars($club['matric_no']) ?></td>
            <td><?= htmlspecialchars($club['email']) ?></td>
            <td><?= htmlspecialchars($club['club_name']) ?></td>
            <td><?= $club['created_at'] ?? '-' ?></td>
          </tr>
        <?php } ?>
        </tbody>
      </table>
      <?php } else { ?>
        <p class="text-muted">No club registrations found for this student.</p>
      <?php } ?>
    </div>
  </div>

  <!-- Certificates Section -->
  <div class="card mb-4 shadow-sm">
    <div class="card-body">
      <h5>Certificates (Total: <?= $cert_count ?>)</h5>
      <?php if($cert_count > 0) { ?>
      <table class="table table-bordered align-middle table-hover">
        <thead class="table-secondary">
          <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Issuer</th>
            <th>Date Issued</th>
            <th>Status</th>
            <th>Description</th>
            <th>File</th>
          </tr>
        </thead>
        <tbody>
        <?php while($cert = $certificates->fetch_assoc()) { ?>
          <tr>
            <td><?= $cert['id'] ?></td>
            <td><?= htmlspecialchars($cert['title']) ?></td>
            <td><?= htmlspecialchars($cert['issuer']) ?></td>
            <td><?= htmlspecialchars($cert['date_issued']) ?></td>
            <td><span class="status-badge <?= $cert['status'] ?>"><?= htmlspecialchars($cert['status']) ?></span></td>
            <td><?= htmlspecialchars($cert['description']) ?></td>
            <td>
              <?php if(!empty($cert['file_path'])) { ?>
                <a href="<?= htmlspecialchars($cert['file_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">View</a>
              <?php } else { ?>
                <span class="text-muted">No file</span>
              <?php } ?>
            </td>
          </tr>
        <?php } ?>
        </tbody>
      </table>
      <?php } else { ?>
        <p class="text-muted">No certificates found for this student.</p>
      <?php } ?>
    </div>
  </div>

  <a href="student.php" class="btn btn-back">⬅️ Back to Students</a>
</div>
</body>
</html>
