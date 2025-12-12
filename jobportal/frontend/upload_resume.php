<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user_type'] !== 'candidate') {
    header('Location: ../frontend/index.html');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Resume</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 40px;
            max-width: 600px;
            margin: auto;
        }
        h2 {
            text-align: center;
        }
        form {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
        }
        input[type="submit"] {
            background-color: #4a00e0;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #3600a0;
        }
    </style>
</head>
<body>

<h2>Upload Your Resume</h2>
<form action="../backend/upload_resume.php" method="POST" enctype="multipart/form-data">
    <input type="file" name="resume" accept=".pdf,.doc,.docx" required />
    <input type="submit" value="Upload Resume" />
</form>

</body>
</html>
