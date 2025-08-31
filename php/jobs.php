<?php
// jobs.php
require_once 'connection.php';
session_start();

// Basic search handling
$search = trim($_GET['q'] ?? '');
if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM jobs WHERE title LIKE ? OR company LIKE ? ORDER BY created_at DESC");
    $like = "%{$search}%";
    $stmt->execute([$like,$like]);
} else {
    $stmt = $pdo->query('SELECT * FROM jobs ORDER BY created_at DESC');
}
$jobs = $stmt->fetchAll();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Jobs</title></head><body>
  <h2>Jobs</h2>
  <p>Welcome <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Guest'); ?> | <a href="logout.php">Logout</a></p>
  <form method="get">
    <input name="q" placeholder="Search jobs" value="<?php echo htmlspecialchars($search); ?>">
    <button>Search</button>
  </form>
  <?php foreach($jobs as $job): ?>
    <div style="border:1px solid #ddd;padding:10px;margin:8px 0">
      <h3><?php echo htmlspecialchars($job['title']); ?></h3>
      <p><?php echo htmlspecialchars($job['company']); ?> • <?php echo htmlspecialchars($job['location']); ?></p>
      <p><?php echo nl2br(htmlspecialchars($job['description'])); ?></p>
      <a href="apply.php?job_id=<?php echo $job['id']; ?>">Apply</a>
    </div>
  <?php endforeach; ?>

</body></html>
