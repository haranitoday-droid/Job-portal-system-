<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user_type'] !== 'candidate') {
    header('Location: ../frontend/login.html');
    exit();
}

$candidate = $_SESSION['user'];
$sender_id = $candidate['candidate_id'];
$sender_type = 'candidate';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['receiver_id'], $_POST['message'])) {
        $receiver_id = intval($_POST['receiver_id']);
        $message = trim($_POST['message']);

        if (!empty($message)) {
            $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, sender_type, message) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiss", $sender_id, $receiver_id, $sender_type, $message);
            $stmt->execute();
            $stmt->close();
        }
    }
    // Redirect to candidate profile after sending
    header("Location: ../backend/candidate_profile.php");
    exit();
} else {
    // If accessed without POST, redirect to candidate profile
    header("Location: ../backend/candidate_profile.php");
    exit();
}
?>
