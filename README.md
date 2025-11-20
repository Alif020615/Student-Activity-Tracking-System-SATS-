# UPTM Student Activity Tracking System (SATS)

## 📖 Overview

The **Student Activity Tracking System (SATS)** is a web-based platform designed for **Universiti Poly-Tech Malaysia (UPTM)** to digitize the management of student extracurricular activities.

It replaces the traditional manual paper-based submission process with a streamlined digital workflow. Students can upload activity proofs (certificates/photos) securely, and faculty members can verify and approve submissions via a dedicated dashboard, ensuring accurate academic records for soft skills and employability tracking.

---

## ✨ Key Features

### 🎓 For Students
* **Digital Submission:** Easily fill out activity details (Name, Date, Level) online.
* **Proof Upload:** Securely upload certificates or photos (PDF/JPG/PNG) as evidence.
* **Submission History:** View a complete log of past activities and their real-time status.
* **Mobile Responsive:** Fully accessible on smartphones for on-the-go submissions.
* **Profile Management:** Update personal details and password securely.

### 👨‍🏫 For Faculty / Administrators
* **Verification Dashboard:** View a consolidated list of pending student submissions.
* **Digital Review:** Preview uploaded certificates directly in the browser without downloading.
* **Approval Workflow:** One-click "Approve" or "Reject" actions with database updates.
* **Role-Based Access:** Secure login ensures only authorized staff can validate records.

---

## 🛠️ Technology Stack

* **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5 (for mobile responsiveness).
* **Backend:** PHP (Native).
* **Database:** MySQL (Relational Database Management System).
* **Server:** Apache (via XAMPP).
* **Tools:** Visual Studio Code, phpMyAdmin, Git.

---

## 🚀 Installation & Setup Guide

Follow these steps to run the project on your local machine:

### Prerequisites
* Install **XAMPP** (or WAMP/MAMP).
* A web browser (Chrome/Edge).

### Steps
1.  **Clone the Repository** (or extract the ZIP file):
    ```bash
    git clone [https://github.com/yourusername/uptm-activity-tracker.git](https://github.com/yourusername/uptm-activity-tracker.git)
    ```
2.  **Move Files:**
    * Copy the project folder into your XAMPP `htdocs` directory.
    * Example path: `C:\xampp\htdocs\uptm-tracker`
3.  **Import Database:**
    * Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
    * Create a new database named `uptm_activity_db`.
    * Click **Import** and select the `database.sql` file from the project folder.
4.  **Configure Connection:**
    * Open `config.php` (or `db_connect.php`) in the project folder.
    * Ensure the settings match your local database (Default user: `root`, Password: ``).
5.  **Run the System:**
    * Open your browser and go to: `http://localhost/uptm-tracker`

---

## 📊 System Flow

The system follows a strict verification workflow:

1.  **Student** logs in ➡️ Submits Activity + Uploads Proof.
2.  **System** validates file type ➡️ Saves as "Pending".
3.  **Faculty** logs in ➡️ Reviews Proof.
4.  **Faculty** Approves/Rejects ➡️ Status updates on Student Dashboard.

---

## 🧪 User Acceptance Testing (UAT) Highlights

Based on testing with **50 respondents** (Students & Faculty):
* **88%** found the interface clean and easy to navigate.
* **52%** rated mobile responsiveness as "Average" to "Good", validating the mobile-first approach.
* **45%** rated the system as "Much Faster" than the previous manual method.

---

## 🛡️ License

This project is developed for educational purposes at Universiti Poly-Tech Malaysia (UPTM).