<?php
session_start();
include("Db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

// Handle certificate upload
$msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_certificate'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $issued_by = mysqli_real_escape_string($conn, $_POST['issued_by']);
    $date_issued = $_POST['date_issued'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $file_name = $_FILES['certificate_file']['name'];
    $file_tmp = $_FILES['certificate_file']['tmp_name'];
    $upload_dir = "uploads/certificates/";

    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
    $file_path = $upload_dir . time() . "_" . basename($file_name);

    if (move_uploaded_file($file_tmp, $file_path)) {
        $sql = "INSERT INTO certificates (title, issuer, date_issued, file_path, description, status, user_id) 
                VALUES ('$title', '$issued_by', '$date_issued', '$file_path', '$description', 'Pending Review', '$user_id')";
        $msg = (mysqli_query($conn, $sql))
            ? "✅ Certificate uploaded successfully — awaiting approval."
            : "❌ Database error: " . mysqli_error($conn);
    } else {
        $msg = "❌ Failed to upload file.";
    }
}

$certificates = mysqli_query($conn, "SELECT * FROM certificates WHERE user_id='$user_id' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Certificates</title>
<link rel="stylesheet" href="home.css"> <!-- Keep your global theme -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* Match other pages layout */
body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(180deg, #027b8b 0%, #014f63 100%);
  margin: 0;
  padding: 0;
  color: #fff;
}

.page-wrapper {
  padding: 100px 0;
  text-align: center;
}

.certificate-section {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 60px 20px;
}

.certificate-card {
  background: rgba(255, 255, 255, 0.15);
  backdrop-filter: blur(12px);
  border-radius: 20px;
  padding: 30px;
  max-width: 700px;
  width: 100%;
  margin-bottom: 40px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

.certificate-card h1 {
  font-size: 2rem;
  color: #2c08f7ff;
  margin-bottom: 10px;
}

.certificate-card p.subtitle {
  color: #000000ff;
  font-size: 1rem;
  margin-bottom: 25px;
}

.certificate-form input, 
.certificate-form textarea {
  width: 100%;
  padding: 12px;
  margin-bottom: 15px;
  border-radius: 10px;
  border: none;
  outline: none;
  font-size: 14px;
}

.certificate-form input[type="file"] {
  color: #050404ff;
  background: rgba(255,255,255,0.2);
  padding: 8px;
}

.certificate-form button {
  width: 100%;
  padding: 12px;
  border-radius: 10px;
  border: none;
  background: #3860e4ff;
  color: white;
  font-weight: bold;
  cursor: pointer;
  transition: 0.3s;
}
.certificate-form button:hover {
  background: #0097a7;
}

/* My Certificates Grid */
.certificates-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 25px;
  margin-top: 30px;
  width: 90%;
  max-width: 1200px;
  margin-left: auto;
  margin-right: auto;
}

.cert-card {
  background: rgba(255, 255, 255, 0.15);
  border-radius: 18px;
  padding: 20px;
  text-align: left;
  color: #0c0a0aff;
  box-shadow: 0 8px 20px rgba(0,0,0,0.25);
  transition: 0.3s;
}
.cert-card:hover {
  transform: translateY(-5px);
}
.cert-card h3 {
  color: #172149ff;
  font-size: 1.2rem;
}
.cert-card a {
  color: #0b0c0cff;
  text-decoration: none;
}
.cert-card a:hover {
  text-decoration: underline;
}

/* Status bar */
.status-bar {
  height: 8px;
  border-radius: 6px;
  overflow: hidden;
  margin-top: 12px;
  background: #3b3737ff;
}
.status-fill {
  height: 100%;
  border-radius: 6px;
}
.Pending\ Review { width: 35%; background: #ff9966; }
.Verified { width: 65%; background: #5b86e5; }
.Approved { width: 100%; background: #56ab2f; }

@media (max-width: 768px) {
  .certificate-card {
    padding: 20px;
  }
}
</style>
</head>
<body>

<!-- Navbar -->
<div id="navbar-container"></div>

<div class="page-wrapper">
  <section class="certificate-section">
    <div class="certificate-card">
      <h1>Upload <span>Certificate</span></h1>
      <p class="subtitle">Submit your certificate for review and approval</p>

      <?php if (!empty($msg)) echo "<p style='color:#00e0ff;font-weight:bold;'>$msg</p>"; ?>

      <form class="certificate-form" method="POST" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Certificate Title" required>
        <input type="text" name="issued_by" placeholder="Issued By" required>
        <input type="date" name="date_issued" required>
        <textarea name="description" rows="3" placeholder="Description" required></textarea>
        <input type="file" name="certificate_file" accept=".pdf,.jpg,.jpeg,.png" required>
        <button type="submit" name="add_certificate"><i class="fa-solid fa-cloud-upload-alt"></i> Submit Certificate</button>
      </form>
    </div>

    <h1>My Certificates</h1>
    <div class="certificates-grid">
      <?php if (mysqli_num_rows($certificates) > 0) { 
        while ($row = mysqli_fetch_assoc($certificates)) { ?>
          <div class="cert-card">
            <h3><?= htmlspecialchars($row['title']); ?></h3>
            <p><b>Issued By:</b> <?= htmlspecialchars($row['issuer']); ?></p>
            <p><b>Date:</b> <?= htmlspecialchars($row['date_issued']); ?></p>
            <p><?= nl2br(htmlspecialchars($row['description'])); ?></p>
            <p><a href="<?= htmlspecialchars($row['file_path']); ?>" target="_blank"><i class="fa-solid fa-file"></i> View File</a></p>
            <div class="status-bar">
              <div class="status-fill <?= str_replace(' ', '\\ ', $row['status']); ?>"></div>
            </div>
            <p style="text-align:right;font-size:12px;color:#00e0ff;"><?= htmlspecialchars($row['status']); ?></p>
          </div>
        <?php } 
      } else { ?>
        <p style="text-align:center;">No certificates uploaded yet.</p>
      <?php } ?>
    </div>
  </section>
</div>

<!-- Footer -->
<div id="footer-container"></div>

<script>
fetch('navbar.html').then(r => r.text()).then(h => document.getElementById('navbar-container').innerHTML = h);
fetch('footer.html').then(r => r.text()).then(h => document.getElementById('footer-container').innerHTML = h);
</script>

</body>
</html>
