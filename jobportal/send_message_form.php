<?php
session_start();
include '../config/db.php';

// Ensure only employer can send messages here
if (!isset($_SESSION['user']) || $_SESSION['user_type'] !== 'employer') {
    header('Location: ../frontend/login.html');
    exit();
}

$employer = $_SESSION['user'];

// Fetch all candidates for dropdown
$candidates = [];
$result = $conn->query("SELECT candidate_id, name, email FROM candidates");
while ($row = $result->fetch_assoc()) {
    $candidates[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Send Message to Candidate</title>
</head>
<body>
    <h2>Send Message to a Candidate</h2>

    <form method="POST" action="../backend/send_message.php">
        <label for="receiver_id">Select Candidate:</label><br>
        <select name="receiver_id" required>
            <option value="">-- Select --</option>
            <?php foreach ($candidates as $cand): ?>
                <option value="<?php echo $cand['candidate_id']; ?>">
                    <?php echo htmlspecialchars($cand['name'] . ' (' . $cand['email'] . ')'); ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <input type="hidden" name="receiver_type" value="Candidate">

        <label for="message">Message:</label><br>
        <textarea name="message" rows="5" cols="50" required></textarea><br><br>

        <button type="submit">Send Message</button>
    </form>

    <br><a href="employee_profile.php">← Back to Profile</a>
</body>
</html>
