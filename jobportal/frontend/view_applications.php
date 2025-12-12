<div style="text-align:center; margin-top: 30px;">
    <a href="browse_jobs.php">
        <button style="padding: 10px 20px; background-color: #3366cc; color: white; border: none; border-radius: 5px;">
            Go to Browse Jobs
        </button>
    </a>
</div>

<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user_type'] !== 'employer') {
    header('Location: ../frontend/login.html');
    exit();
}

$employer = $_SESSION['user'];
$employer_id = $employer['employer_id'];

// Update application status if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['application_id'], $_POST['new_status'])) {
    $application_id = $_POST['application_id'];
    $new_status = $_POST['new_status'];
    $stmt = $conn->prepare("UPDATE applications SET status = ? WHERE application_id = ?");
    $stmt->bind_param("si", $new_status, $application_id);
    $stmt->execute();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>View Applications</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f2f2f2; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 20px; border-radius: 10px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: left; }
        th { background-color: #3366cc; color: white; }
        form.inline { display: inline; }
        .status-select { padding: 5px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Applications for Your Job Posts</h2>

    <?php
    $sql = "SELECT a.application_id, a.application_date, a.status,
                   c.name AS candidate_name, c.email AS candidate_email, c.skills, c.resume_path,
                   j.title AS job_title
            FROM applications a
            JOIN candidates c ON a.candidate_id = c.candidate_id
            JOIN jobs j ON a.job_id = j.job_id
            WHERE j.employer_id = ?
            ORDER BY a.application_date DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $employer_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Job Title</th>
                <th>Candidate Name</th>
                <th>Email</th>
                <th>Skills</th>
                <th>Resume</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['job_title']); ?></td>
                    <td><?php echo htmlspecialchars($row['candidate_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['candidate_email']); ?></td>
                    <td><?php echo nl2br(htmlspecialchars($row['skills'])); ?></td>
                    <td>
                        <?php if (!empty($row['resume_path'])): ?>
                            <a href="../uploads/<?php echo htmlspecialchars($row['resume_path']); ?>" target="_blank">View Resume</a>
                        <?php else: ?>
                            N/A
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                    <td>
                        <form method="POST" class="inline">
                            <input type="hidden" name="application_id" value="<?php echo $row['application_id']; ?>">
                            <select name="new_status" class="status-select" required>
                                <option value="">--Change--</option>
                                <option value="Accepted">Accept</option>
                                <option value="Rejected">Reject</option>
                            </select>
                            <button type="submit">Update</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No applications found for your jobs yet.</p>
    <?php endif; ?>
</div>
</body>
</html>
