<?php
include '../config/db.php';

if (!isset($_GET['type'])) {
    echo json_encode([]);
    exit();
}

$type = $_GET['type'];

if ($type === 'Employer') {
    $sql = "SELECT employer_id AS id, name, email FROM employers";
} else if ($type === 'Candidate') {
    $sql = "SELECT candidate_id AS id, name, email FROM candidates";
} else {
    echo json_encode([]);
    exit();
}

$result = $conn->query($sql);
$users = [];

while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

header('Content-Type: application/json');
echo json_encode($users);
?>
