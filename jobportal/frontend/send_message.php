
<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user_type'] !== 'candidate') {
    header('Location: ../frontend/login.html');
    exit();
}



$candidate = $_SESSION['user'];
?>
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

