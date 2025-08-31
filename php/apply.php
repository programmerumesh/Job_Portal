<?php
require_once 'connection.php';
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$job_id = intval($_GET['job_id'] ?? 0);
if (!$job_id) { echo 'Job not specified.'; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cover = trim($_POST['cover'] ?? '');
    $stmt = $pdo->prepare('INSERT INTO applications (user_id,job_id,cover_letter,applied_at) VALUES(?,?,?,NOW())');
    $stmt->execute([$_SESSION['user_id'],$job_id,$cover]);
    $success = true;
}
// get job
$stmt = $pdo->prepare('SELECT * FROM jobs WHERE id = ?');
$stmt->execute([$job_id]);
$job = $stmt->fetch();
if (!$job) { echo 'Job not found.'; exit; }
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Apply</title></head><body>
  <h2>Apply: <?php echo htmlspecialchars($job['title']); ?></h2>
  <?php if (!empty($success)) echo '<p style="color:green">Application sent.</p>'; ?>
  <form method="post">
    <label>Cover Letter<br><textarea name="cover" rows="6"></textarea></label><br>
    <button type="submit">Submit Application</button>
  </form>
  <p><a href="jobs.php">Back to jobs</a></p>
</body></html>
