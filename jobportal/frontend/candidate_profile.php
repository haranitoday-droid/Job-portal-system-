<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user_type'] !== 'candidate') {
    header("Location: ../frontend/login.html");
    exit();
}

$user = $_SESSION['user'];
$email = $user['email'];

$sql = "SELECT * FROM candidates WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$candidate = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Candidate Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #8e2de2, #4a00e0);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .profile-container {
            background-color: #fff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 600px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: #555;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        textarea {
            width: 100%;
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
        }

        button {
            width: 100%;
            background-color: #4a00e0;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #3c00ba;
        }

        .logout-link {
            text-align: center;
            margin-top: 15px;
        }

        .logout-link a {
            color: #4a00e0;
            text-decoration: none;
        }

        .logout-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="profile-container">
    <h2>Candidate Profile</h2>
    <form action="../frontend/dashboard_candidate.php" method="POST">
        <div class="form-group">
            <label for="name">Full Name:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($candidate['name']) ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email (read-only):</label>
            <input type="email" name="email" value="<?= htmlspecialchars($candidate['email']) ?>" readonly>
        </div>
        <div class="form-group">
            <label for="phone">Phone:</label>
            <input type="tel" name="phone" value="<?= htmlspecialchars($candidate['phone_number']) ?>">
        </div>
        <div class="form-group">
            <label for="skills">Skills:</label>
            <input type="text" name="skills" value="<?= htmlspecialchars($candidate['skills']) ?>">
        </div>
        <div class="form-group">
            <label for="experience">Experience (in years):</label>
            <input type="text" name="experience" value="<?= htmlspecialchars($candidate['experience']) ?>">
        </div>
        <div class="form-group">
            <label for="bio">Short Bio:</label>
            <textarea name="bio" rows="4"><?= htmlspecialchars($candidate['bio']) ?></textarea>
        </div>
        <button type="submit">Update Profile</button>
    </form>
    <div class="logout-link">
        <a href="../backend/logout.php">Logout</a>
    </div>
</div>

</body>
</html>
