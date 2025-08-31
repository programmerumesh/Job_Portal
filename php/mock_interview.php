<?php
$questions = [
    'Tell me about yourself in 60 seconds.',
    'Explain a challenging bug you fixed recently.',
    'How do you optimize SQL queries?',
    'What is OOP and why use it?'
];
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Mock Interview</title></head><body>
  <h2>Mock Interview Practice</h2>
  <ol>
    <?php foreach ($questions as $q) echo '<li>'.htmlspecialchars($q).'</li>'; ?>
  </ol>
  <p>Practice answering aloud and time yourself.</p>
</body></html>
