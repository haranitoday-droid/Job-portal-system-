<?php
session_start();
include '../config/db.php';

// Check login
if (!isset($_SESSION['user'])) {
    header('Location: ../frontend/index.html');
    exit();
}

$user_type = $_SESSION['user_type'];
$is_candidate = $user_type === 'candidate';
$is_employer = $user_type === 'employer';
$candidate_id = $is_candidate ? $_SESSION['user']['candidate_id'] : null;

// Fetch jobs
$jobs_result = $conn->query("
    SELECT jobs.*, employers.company_name 
    FROM jobs 
    JOIN employers ON jobs.employer_id = employers.employer_id 
    ORDER BY jobs.post_date DESC
");

// For candidates: get applied jobs
$applications = [];
if ($is_candidate) {
    $app_result = $conn->query("SELECT job_id, status FROM applications WHERE candidate_id = $candidate_id");
    while ($row = $app_result->fetch_assoc()) {
        $applications[$row['job_id']] = $row['status'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Browse Jobs - Job Portal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px auto;
            max-width: 900px;
            background: #f5f5f5;
            padding: 20px;
        }
        h1 {
            text-align: center;
        }
        .job-card {
            background: white;
            border-radius: 8px;
            padding: 15px 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .job-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .job-title {
            font-size: 20px;
            margin: 0;
        }
        .company-name {
            font-weight: bold;
            color: #555;
        }
        .job-location, .job-salary, .job-exp, .job-skills {
            margin: 6px 0;
        }
        .apply-btn, .post-btn {
            background-color: #4a00e0;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
        }
        .apply-btn:disabled {
            background-color: #999;
            cursor: default;
        }
        .status {
            font-weight: bold;
            margin-left: 10px;
            font-size: 14px;
        }
        .nav {
            text-align: center;
            margin-bottom: 20px;
        }
        .nav a {
            margin: 0 15px;
            color: #4a00e0;
            text-decoration: none;
            font-weight: 600;
        }
        .nav a:hover {
            text-decoration: underline;
        }
        .post-job-wrapper {
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="nav">
    <?php if ($is_candidate): ?>
        <a href="dashboard_candidate.php">My Profile</a>
    <?php elseif ($is_employer): ?>
        <a href="dashboard_employer.php">Dashboard</a>
    <?php endif; ?>
    <a href="browse_jobs.php">Browse Jobs</a>
    <a href="messages.php">Messages</a>
    <a href="../backend/logout.php">Logout</a>
</div>

<?php if ($is_employer): ?>
    <div class="post-job-wrapper">
        <a href="post_job.php" class="post-btn">➕ Post a New Job</a>
    </div>
<?php endif; ?>

<h1>Available Jobs</h1>

<?php if ($jobs_result->num_rows > 0): ?>
    <?php while ($job = $jobs_result->fetch_assoc()): ?>
        <div class="job-card">
            <div class="job-header">
                <h2 class="job-title"><?= htmlspecialchars($job['title']) ?></h2>
                <span class="company-name"><?= htmlspecialchars($job['company_name']) ?></span>
            </div>
            <p class="job-location"><strong>Location:</strong> <?= htmlspecialchars($job['location']) ?></p>
            <p class="job-salary"><strong>Salary:</strong> <?= htmlspecialchars($job['salary']) ?></p>
            <p class="job-exp"><strong>Experience Required:</strong> <?= htmlspecialchars($job['experience_required']) ?></p>
            <p class="job-skills"><strong>Skills Required:</strong> <?= nl2br(htmlspecialchars($job['skills_required'])) ?></p>
            <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($job['description'])) ?></p>

            <?php if ($is_candidate): ?>
                <?php if (isset($applications[$job['job_id']])): ?>
                    <button class="apply-btn" disabled>Applied</button>
                    <span class="status">Status: <?= htmlspecialchars($applications[$job['job_id']]) ?></span>
                <?php else: ?>
                    <form method="POST" action="../backend/apply_job.php" style="margin-top:10px;">
                        <input type="hidden" name="job_id" value="<?= $job['job_id'] ?>" />
                        <button type="submit" class="apply-btn">Apply</button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>No jobs found at the moment. Please check back later.</p>
<?php endif; ?>

</body>
</html>
