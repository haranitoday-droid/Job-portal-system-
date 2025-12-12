<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user_type'] !== 'employer') {
    header("Location: ../frontend/login.html");
    exit();
}

$employer = $_SESSION['user'];
$employer_id = $employer['employer_id'];
$company_name = $employer['company_name'];

$title = $_POST['title'];
$description = $_POST['description'];
$location = $_POST['location'];
$salary = $_POST['salary'];
$experience_required = $_POST['experience_required'];
$skills_required = $_POST['skills_required'];

$sql = "INSERT INTO jobs (employer_id, title, description, location, salary, experience_required, skills_required, post_date)
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";

$stmt = $conn->prepare($sql);
$stmt->bind_param("issssss", $employer_id, $title, $description, $location, $salary, $experience_required, $skills_required);

if ($stmt->execute()) {
    echo "<script>alert('Job posted successfully!'); window.location.href='dashboard_employer.php';</script>";
} else {
    echo "Error: " . $conn->error;
}
?>
