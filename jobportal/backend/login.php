<?php
session_start();
include '../config/db.php';

$email = $_POST['email'];
$password = $_POST['password'];
$user_type = $_POST['user_type'];

$table = $user_type === 'employer' ? 'employers' : 'candidates';
$sql = "SELECT * FROM $table WHERE email='$email' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $_SESSION['user'] = $result->fetch_assoc();
    $_SESSION['user_type'] = $user_type;
    // Redirect to index.html
    header("Location: ../frontend/browse_jobs.php");
    exit();
} else {
    echo "Invalid credentials";
}
?>
