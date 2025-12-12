<?php
session_start();
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $user_type = $_POST['user_type'];

    if ($user_type === 'candidate') {
        $stmt = $conn->prepare("INSERT INTO candidates (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password);
        $stmt->execute();
        $candidate_id = $stmt->insert_id;

        $_SESSION['user'] = ['candidate_id' => $candidate_id, 'name' => $name, 'email' => $email];
        $_SESSION['user_type'] = 'candidate';
        header("Location: ../frontend/dashboard_candidate.php");
        exit();
    } else {
        $stmt = $conn->prepare("INSERT INTO employers (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password);
        $stmt->execute();
        $employer_id = $stmt->insert_id;

        $_SESSION['user'] = ['employer_id' => $employer_id, 'name' => $name, 'email' => $email];
        $_SESSION['user_type'] = 'employer';
        header("Location: ../frontend/dashboard_employer.php");
        exit();
    }
}
?>
