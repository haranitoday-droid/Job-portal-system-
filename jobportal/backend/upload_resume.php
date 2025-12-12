<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user_type'] !== 'candidate') {
    header('Location: ../frontend/index.html');
    exit();
}

$candidate_id = $_SESSION['user']['candidate_id'];

if (isset($_FILES['resume']) && $_FILES['resume']['error'] === 0) {
    $allowed_ext = ['pdf', 'doc', 'docx'];
    $file_name = $_FILES['resume']['name'];
    $file_tmp = $_FILES['resume']['tmp_name'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    if (in_array($file_ext, $allowed_ext)) {
        $upload_dir = '../uploads/resumes/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $new_name = "resume_" . $candidate_id . "_" . time() . "." . $file_ext;
        $file_path = $upload_dir . $new_name;

        if (move_uploaded_file($file_tmp, $file_path)) {
            $db_path = 'uploads/resumes/' . $new_name;
            $stmt = $conn->prepare("UPDATE candidates SET resume_path = ? WHERE candidate_id = ?");
            $stmt->bind_param("si", $db_path, $candidate_id);
            $stmt->execute();

            echo "<script>alert('Resume uploaded successfully.'); window.location.href='../frontend/dashboard_candidate.php';</script>";
        } else {
            echo "Failed to upload file.";
        }
    } else {
        echo "Invalid file type. Only PDF, DOC, and DOCX are allowed.";
    }
} else {
    echo "No file uploaded or error occurred.";
}
?>
