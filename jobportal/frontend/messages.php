<?php 
session_start();
include '../config/db.php';

// Check login
if (!isset($_SESSION['user']) || !isset($_SESSION['user_type'])) {
    header('Location: ../frontend/login.html');
    exit();
}

$user_id = $_SESSION['user_type'] === 'candidate' ? $_SESSION['user']['candidate_id'] : $_SESSION['user']['employer_id'];
$user_type = $_SESSION['user_type'];

// Handle message sending
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['receiver_id'], $_POST['receiver_type'], $_POST['message'])) {
    $receiver_id = intval($_POST['receiver_id']);
    $receiver_type = $_POST['receiver_type'];
    $message = trim($_POST['message']);
    if ($message !== '') {
        $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, sender_type, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $user_id, $receiver_id, $user_type, $message);
        $stmt->execute();
        header("Location: messages.php?chat_with_id=$receiver_id&chat_with_type=$receiver_type");
        exit();
    }
}

// Chat partner
$chat_with_id = isset($_GET['chat_with_id']) ? intval($_GET['chat_with_id']) : null;
$chat_with_type = $_GET['chat_with_type'] ?? null;

// Load partners
if ($user_type === 'candidate') {
    $partners_result = $conn->query("
        SELECT DISTINCT employers.employer_id, employers.name
        FROM employers
        JOIN messages ON 
            ((messages.sender_id = employers.employer_id AND messages.sender_type='Employer' AND messages.receiver_id = $user_id) OR
             (messages.receiver_id = employers.employer_id AND messages.receiver_type = 'Employer' AND messages.sender_id = $user_id))
    ");
    $all_partners_result = $conn->query("SELECT employer_id AS id, name FROM employers");
} else {
    $partners_result = $conn->query("
        SELECT DISTINCT candidates.candidate_id, candidates.name
        FROM candidates
        JOIN messages ON 
            ((messages.sender_id = candidates.candidate_id AND messages.sender_type='Candidate' AND messages.receiver_id = $user_id) OR
             (messages.receiver_id = candidates.candidate_id AND messages.receiver_type = 'Candidate' AND messages.sender_id = $user_id))
    ");
    $all_partners_result = $conn->query("SELECT candidate_id AS id, name FROM candidates");
}

// Load messages
$messages = [];
if ($chat_with_id && $chat_with_type) {
    $stmt = $conn->prepare("
        SELECT * FROM messages WHERE
        (sender_id = ? AND sender_type = ? AND receiver_id = ?) OR
        (sender_id = ? AND sender_type = ? AND receiver_id = ?)
        ORDER BY sent_at ASC
    ");
    $stmt->bind_param("isisis", $user_id, $user_type, $chat_with_id, $chat_with_id, $chat_with_type, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Messages</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
        }
        .nav a {
            margin-right: 20px;
            text-decoration: none;
            font-weight: bold;
            color: #4a00e0;
        }
        .container {
            display: flex;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #ddd;
            height: 600px;
        }
        .sidebar {
            width: 30%;
            border-right: 1px solid #ddd;
            padding: 15px;
            overflow-y: auto;
        }
        .sidebar h3 {
            margin-top: 0;
        }
        .sidebar a {
            display: block;
            margin: 8px 0;
            padding: 6px;
            text-decoration: none;
            color: #333;
            border-radius: 4px;
        }
        .sidebar a.active, .sidebar a:hover {
            background-color: #4a00e0;
            color: white;
        }
        .chat {
            width: 70%;
            display: flex;
            flex-direction: column;
            padding: 15px;
        }
        .messages-list {
            flex-grow: 1;
            overflow-y: auto;
            background: #fafafa;
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 6px;
        }
        .message {
            max-width: 70%;
            margin-bottom: 10px;
            padding: 8px 12px;
            border-radius: 12px;
            clear: both;
        }
        .sent {
            background-color: #4a00e0;
            color: white;
            margin-left: auto;
        }
        .received {
            background-color: #e0e0e0;
            margin-right: auto;
        }
        form {
            display: flex;
            margin-top: 10px;
        }
        textarea {
            flex: 1;
            height: 50px;
            border-radius: 6px;
            border: 1px solid #ccc;
            resize: none;
            padding: 8px;
            font-family: Arial;
        }
        button {
            background: #4a00e0;
            color: white;
            border: none;
            padding: 10px 16px;
            margin-left: 10px;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="nav">
    <a href="<?= $user_type === 'candidate' ? 'dashboard_candidate.php' : 'dashboard_employer.php' ?>">My Profile</a>
    <a href="browse_jobs.php">Browse Jobs</a>
    <a href="messages.php">Messages</a>
    <a href="../backend/logout.php">Logout</a>
</div>

<div class="container">
    <div class="sidebar">
        <h3>Chats</h3>
        <?php
        if ($partners_result && $partners_result->num_rows > 0) {
            while ($p = $partners_result->fetch_assoc()) {
                $pid = $p[$user_type === 'candidate' ? 'employer_id' : 'candidate_id'];
                $pname = htmlspecialchars($p['name']);
                $type = $user_type === 'candidate' ? 'Employer' : 'Candidate';
                $active = ($chat_with_id === (int)$pid) ? 'active' : '';
                echo "<a class='$active' href='messages.php?chat_with_id=$pid&chat_with_type=$type'>$pname</a>";
            }
        } else {
            echo "<p>No chats yet.</p>";
        }
        ?>

        <h3>Start New Chat</h3>
        <form method="GET" action="messages.php">
            <select name="chat_with_id" required>
                <option value="">Select a person</option>
                <?php
                if ($all_partners_result && $all_partners_result->num_rows > 0) {
                    while ($ap = $all_partners_result->fetch_assoc()) {
                        echo "<option value='{$ap['id']}'>" . htmlspecialchars($ap['name']) . "</option>";
                    }
                }
                ?>
            </select>
            <input type="hidden" name="chat_with_type" value="<?= $user_type === 'candidate' ? 'Employer' : 'Candidate' ?>">
            <button type="submit">Start</button>
        </form>
    </div>

    <div class="chat">
        <?php if ($chat_with_id && $chat_with_type): ?>
            <h3>
                Chat with 
                <?php
                    $res = $conn->query("SELECT name FROM " . strtolower($chat_with_type) . "s WHERE " . strtolower($chat_with_type) . "_id = $chat_with_id");
                    echo htmlspecialchars($res->fetch_assoc()['name'] ?? 'Unknown');
                ?>
            </h3>
            <div class="messages-list" id="msgbox">
                <?php if (count($messages) > 0): ?>
                    <?php foreach ($messages as $msg): ?>
                        <div class="message <?= ($msg['sender_id'] == $user_id && $msg['sender_type'] == $user_type) ? 'sent' : 'received' ?>">
                            <small><?= htmlspecialchars($msg['sent_at']) ?></small><br>
                            <?= nl2br(htmlspecialchars($msg['message'])) ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No messages yet.</p>
                <?php endif; ?>
            </div>
            <form method="POST">
                <textarea name="message" placeholder="Type message..." required></textarea>
                <input type="hidden" name="receiver_id" value="<?= $chat_with_id ?>">
                <input type="hidden" name="receiver_type" value="<?= $chat_with_type ?>">
                <button type="submit">Send</button>
            </form>
        <?php else: ?>
            <p style="text-align:center;">Select a chat or start a new one.</p>
        <?php endif; ?>
    </div>
</div>

<script>
    // Auto-scroll to bottom of messages
    const box = document.getElementById("msgbox");
    if (box) box.scrollTop = box.scrollHeight;
</script>

</body>
</html>
