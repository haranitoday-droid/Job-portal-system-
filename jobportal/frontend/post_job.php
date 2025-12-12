<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user_type'] !== 'employer') {
    header("Location: ../frontend/login.html");
    exit();
}

$employer = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Post a Job</title>
    <style>
        body { font-family: Arial; background: #f8f8f8; padding: 20px; }
        .container { max-width: 700px; margin: auto; background: white; padding: 30px; border-radius: 10px; }
        input, textarea, select { width: 100%; padding: 10px; margin: 10px 0; }
        label { font-weight: bold; }
        button { padding: 10px 20px; background-color: #28a745; color: white; border: none; border-radius: 5px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Post a Job</h2>
    <form method="POST" action="post_job_process.php">
        <label>Job Title:</label>
        <input type="text" name="title" required>

        <label>Description:</label>
        <textarea name="description" rows="5" required></textarea>

        <label>Location:</label>
        <input type="text" name="location" required>

        <label>Salary:</label>
        <input type="text" name="salary" required>

        <label>Experience Required:</label>
        <input type="text" name="experience_required" required>

        <label>Skills Required:</label>
        <textarea name="skills_required" rows="3" required></textarea>

        <!-- Optional display of company name -->
        <label>Company Name:</label>
        <input type="text" name="company_name" required>

        <button type="submit">Post Job</button>
    </form>
</div>
</body>
</html>
