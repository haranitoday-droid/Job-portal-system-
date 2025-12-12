<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_type'] !== 'candidate') {
    header("Location: login.html");
    exit();
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Candidate Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #00b4db, #0083b0);
            margin: 0;
            padding: 0;
        }

        .dashboard {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        .info {
            margin: 20px 0;
            text-align: center;
        }

        .info p {
            font-size: 16px;
            color: #555;
        }

        .actions {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 30px;
        }

        .actions a {
            text-decoration: none;
            padding: 12px;
            text-align: center;
            border-radius: 8px;
            background: #0083b0;
            color: white;
            font-weight: 600;
        }

        .actions a:hover {
            background: #005f77;
        }
    </style>
</head>
<body>
<div class="dashboard">
    <h2>Welcome, <?= htmlspecialchars($user['name']) ?></h2>
    <div class="info">
        <p>Email: <?= htmlspecialchars($user['email']) ?></p>
    </div>
    <div class="actions">
        <a href="browse_jobs.php">Browse Jobs</a>
        <a href="candidate_profile.php">Edit Profile</a>
        <a href="messages.php">Messages</a>
        <a href="view_my_application.php">view my application</a>
        <a href="upload_resume.php">upload resume</a>
        <a href="../backend/logout.php">Logout</a>
    </div>
</div>
</body>
</html>
