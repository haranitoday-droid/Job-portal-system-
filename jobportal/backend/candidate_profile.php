<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user_type'] !== 'candidate') {
    header('Location: ../frontend/login.html');
    exit();
}



$candidate = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Candidate Profile</title>
</head>
<body>
    <h2>Welcome, <?php echo htmlspecialchars($candidate['name']); ?>!</h2>

    <h3>Your Profile Information</h3>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($candidate['email']); ?></p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($candidate['phone_number']); ?></p>
    <p><strong>Address:</strong> <?php echo htmlspecialchars($candidate['address']); ?></p>
    <p><strong>Age:</strong> <?php echo htmlspecialchars($candidate['age']); ?></p>
    <p><strong>Gender:</strong> <?php echo htmlspecialchars($candidate['gender']); ?></p>
    <p><strong>Education:</strong> <?php echo htmlspecialchars($candidate['education_qualification']); ?></p>
    <p><strong>Skills:</strong> <?php echo htmlspecialchars($candidate['skills']); ?></p>
    <p><strong>Experience:</strong> <?php echo htmlspecialchars($candidate['experience']); ?></p>

    <?php if (!empty($candidate['resume_path'])): ?>
        <p><strong>Resume:</strong> 
            <a href="../uploads/<?php echo htmlspecialchars($candidate['resume_path']); ?>" target="_blank">View / Download</a>
        </p>
    <?php else: ?>
        <p><strong>Resume:</strong> Not uploaded yet.</p>
    <?php endif; ?>

    <hr>
    <h3>Actions</h3>
    <ul>
        <li><a href="upload_resume.php">📄 Upload Resume</a></li>
        <li><a href="browse_jobs.php">🔍 Browse & Apply for Jobs</a></li>
        <li><a href="message.php">✉️ View Messages</a></li>
    </ul>

    <br><a href="logout.php">Logout</a>
</body>
</html>
<?php
// Fetch employers for dropdown
$employers = [];
$result = $conn->query("SELECT employer_id, name, email FROM employers");
while ($row = $result->fetch_assoc()) {
    $employers[] = $row;
}
?>

<h2>Candidate Profile</h2>
<p><strong>Name:</strong> <?php echo htmlspecialchars($candidate['name']); ?></p>
<p><strong>Email:</strong> <?php echo htmlspecialchars($candidate['email']); ?></p>
<!-- Add more profile fields as needed -->

<hr>
<h3>Send Message to Employer</h3>
<form method="POST" action="../backend/send_message.php">
    <label for="receiver_id">Select Employer:</label><br>
    <select name="receiver_id" required>
        <option value="">-- Select --</option>
        <?php foreach ($employers as $emp): ?>
            <option value="<?php echo $emp['employer_id']; ?>">
                <?php echo htmlspecialchars($emp['name'] . ' (' . $emp['email'] . ')'); ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <input type="hidden" name="receiver_type" value="Employer">

    <label for="message">Your Message:</label><br>
    <textarea name="message" rows="5" cols="40" required></textarea><br><br>

    <button type="submit">Send Message</button>
</form>
