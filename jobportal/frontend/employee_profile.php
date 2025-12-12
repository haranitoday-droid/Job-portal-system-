<?php
session_start();
include '../config/db.php';

// Check if logged in as employer
if (!isset($_SESSION['user']) || $_SESSION['user_type'] !== 'employer') {
    header("Location: ../frontend/login.html");
    exit();
}

$employer = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employer Profile</title>
</head>
<body>
    <h2>Welcome, <?php echo htmlspecialchars($employer['name']); ?>!</h2>

    <h3>Your Profile Details</h3>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($employer['email']); ?></p>
    <p><strong>Company:</strong> <?php echo htmlspecialchars($employer['company_name']); ?></p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($employer['phone_number']); ?></p>
    <p><strong>Address:</strong> <?php echo htmlspecialchars($employer['address']); ?></p>
    <p><strong>Skills:</strong> <?php echo htmlspecialchars($employer['skills']); ?></p>
    <p><strong>Experience:</strong> <?php echo htmlspecialchars($employer['experience']); ?></p>

    <hr>
    <h3>Actions</h3>
    <ul>
        <li><a href="post_job.php">➕ Post a Job</a></li>
        <li><a href="view_applications_employer.php">📄 View Applications</a></li>
        <li><a href="browse_jobs.php">🔍 Browse Jobs</a></li>
        <li><a href="send_message_form.php">✉️ Send Message</a></
        <li><a href="message.php">✉️ Send Message</a></
