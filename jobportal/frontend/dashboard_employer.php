<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user_type'] !== 'employer') {
    header("Location: ../frontend/login.html");
    exit();
}

$employer = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employer Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 20px;
        }
        h2 {
            color: #4a00e0;
        }
        .nav a {
            margin-right: 20px;
            text-decoration: none;
            font-weight: bold;
            color: #4a00e0;
        }
        .card {
            background: white;
            padding: 20px;
            margin-top: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <h2>Welcome, <?= htmlspecialchars($employer['name']) ?>!</h2>

    <div class="nav">
        <a href="post_job.php">Post a Job</a>
        <a href="view_applications.php">View Applications</a>
        <a href="browse_jobs.php">Browse Jobs</a>
        <a href="messages.php">Messages</a>
        <a href="employee_profile.php">profile</a>
        <a href="../backend/logout.php">Logout</a>
    </div>

    <div class="card">
        <h3>Company Profile</h3>
        <p><strong>Name:</strong> <?= htmlspecialchars($employer['name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($employer['email']) ?></p>
        <p><strong>Company:</strong> <?= htmlspecialchars($employer['company_name']) ?></p>
    </div>
</body>
</html>
