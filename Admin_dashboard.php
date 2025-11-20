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

$admin_id = $_SESSION['user_id'] ?? 0;

// Default admin info
$admin = [
    'username' => 'Admin',
    'email' => 'admin@example.com',
    'image_path' => 'images/admin1.jpg'
];

// Fetch admin info
if ($admin_id > 0) {
    $stmt = $conn->prepare("SELECT username, email, image_path FROM users WHERE id=? AND role='admin'");
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $admin = $result->fetch_assoc();
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HEP Admin Dashboard</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #f5f7fa;
    color: #333;
}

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
    box-shadow: 3px 0 10px rgba(0,0,0,0.15);
}
.sidebar .logo {
    text-align: center;
    margin-bottom: 30px;
}
.sidebar .logo img {
    width: 100px;
    border-radius: 50%;
    border: 3px solid #fff;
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
.sidebar ul li a:hover,
.sidebar ul li a.active {
    background: rgba(255,255,255,0.2);
}

/* Main content */
.main-content {
    margin-left: 250px;
    padding: 30px;
}

/* Dashboard Header */
.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    background: #fff;
    padding: 20px 25px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    margin-bottom: 20px;
}
.dashboard-header h2 {
    font-weight: bold;
    color: #003366;
}
.admin-profile {
    display: flex;
    align-items: center;
    gap: 10px;
}
.admin-profile img {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    border: 2px solid #003366;
    object-fit: cover;
    cursor: pointer;
    transition: transform 0.2s;
}
.admin-profile img:hover {
    transform: scale(1.1);
}

/* Cards */
.card {
    border-radius: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
    background: #fff;
}
.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}
.card i {
    font-size: 2.2rem;
}

/* Modal */
.modal-backdrop {
    background-color: rgba(0,0,0,0.5);
}
.modal-content {
    border-radius: 15px;
}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="logo">
        <img src="images/logo.png" alt="HEP Logo">
        <h4>HEP Admin</h4>
    </div>
    <ul>
        <li><a href="Admin_dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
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
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
    <?php elseif (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
    <?php endif; ?>

    <div class="dashboard-header mb-4">
        <h2>Welcome, <?= htmlspecialchars($admin['username']) ?></h2>
        <div class="admin-profile">
            <img src="<?= htmlspecialchars($admin['image_path']) ?>" alt="Admin" data-bs-toggle="modal" data-bs-target="#updateModal">
            <div>
                <span class="fw-bold"><?= htmlspecialchars($admin['username']) ?></span><br>
                <small><?= htmlspecialchars($admin['email']) ?></small>
            </div>
        </div>
    </div>

    <!-- Dashboard Cards -->
    <div class="row g-4">
        <div class="col-md-3">
            <a href="announcement_admin.php" class="text-decoration-none text-dark">
                <div class="card p-4 text-center">
                    <i class="fas fa-bullhorn text-danger"></i>
                    <h5 class="mt-2">Announcements</h5>
                    <p>Manage all announcements</p>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="admin_event.php" class="text-decoration-none text-dark">
                <div class="card p-4 text-center">
                    <i class="fas fa-calendar-check text-success"></i>
                    <h5 class="mt-2">Events</h5>
                    <p>Manage events</p>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="student.php" class="text-decoration-none text-dark">
                <div class="card p-4 text-center">
                    <i class="fas fa-users text-primary"></i>
                    <h5 class="mt-2">Students</h5>
                    <p>View & manage students</p>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="certificate_admin.php" class="text-decoration-none text-dark">
                <div class="card p-4 text-center">
                    <i class="fas fa-award text-warning"></i>
                    <h5 class="mt-2">Certificates</h5>
                    <p>Track certificates</p>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="clubs_admin.php" class="text-decoration-none text-dark">
                <div class="card p-4 text-center">
                    <i class="fas fa-building-columns text-info"></i>
                    <h5 class="mt-2">Clubs</h5>
                    <p>Manage student clubs</p>
                </div>
            </a>
        </div>
    </div>
</div>

<!-- Update Modal -->
<div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="admin_updatepp.php" method="POST" enctype="multipart/form-data" class="modal-content p-4">
      <div class="modal-header border-0">
        <h5 class="modal-title" id="updateModalLabel">Update Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
        <button type="submit" class="btn btn-primary w-100">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
