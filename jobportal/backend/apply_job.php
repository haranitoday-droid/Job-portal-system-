<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user_type'] !== 'candidate') {
    header('Location: ../frontend/login.html');
    exit();
}

$candidate = $_SESSION['user'];
$candidate_id = $candidate['candidate_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Applications</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 10px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: left; }
        th { background-color: #3366cc; color: white; }
    </style>
</head>
<body>
<div class="container">
    <h2>My Job Applications</h2>

    <?php
    $sql = "SELECT a.application_date, a.status, j.title, e.name AS employer_name
            FROM applications a
            JOIN jobs j ON a.job_id = j.job_id
            JOIN employers e ON j.employer_id = e.employer_id
            WHERE a.candidate_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $candidate_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Job Title</th>
                <th>Employer</th>
                <th>Application Date</th>
                <th>Status</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['employer_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['application_date']); ?></td>
                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>You have not applied to any jobs yet.</p>
    <?php endif; ?>
</div>
</body>
</html>
