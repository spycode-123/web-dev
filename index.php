<?php
require 'db.php';  // make sure db.php is in the same folder

$stmt = $pdo->query('SELECT * FROM users');
$users = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Users</title>
</head>
<body>
  <h1>Users</h1>
  <ul>
    <?php foreach ($users as $u): ?>
      <li><?= htmlspecialchars($u['name']) ?> — <?= htmlspecialchars($u['email']) ?></li>
    <?php endforeach; ?>
  </ul>
</body>
</html>
