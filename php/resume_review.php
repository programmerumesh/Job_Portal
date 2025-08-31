<?php
// resume_review.php - very simple demo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $text = trim($_POST['resume'] ?? '');
    $length = strlen($text);
    // naive keyword check
    $keywords = ['HTML','CSS','JavaScript','PHP','MySQL','SQL','project'];
    $found = [];
    foreach ($keywords as $k) {
        if (stripos($text,$k) !== false) $found[] = $k;
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Resume Review</title></head><body>
  <h2>Resume Review (Demo)</h2>
  <form method="post">
    <textarea name="resume" rows="12" cols="80"><?php echo htmlspecialchars($_POST['resume'] ?? ''); ?></textarea><br>
    <button>Review</button>
  </form>
  <?php if (isset($length)): ?>
    <h3>Analysis</h3>
    <p>Length: <?php echo $length; ?> characters</p>
    <p>Detected keywords: <?php echo $found ? implode(', ', $found) : 'None detected'; ?></p>
    <p>Tip: Include specific project names, technologies, and metrics.</p>
  <?php endif; ?>
</body></html>
