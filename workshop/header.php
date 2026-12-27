<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'PodzStudy') ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
 
  <header class="site-header">
    <nav>
      <a href="index.php" class="logo">Podz<span>Study</span></a>
      <ul class="nav-links">
        <li><a href="index.php#work">Study</a></li>
        <li><a href="index.php#about">About</a></li>
        <li><a href="index.php#teaching">Course</a></li>
      </ul>
     <?php if (isset($_SESSION['user_id'])): ?>
  <button class="primary-button" onclick="window.location.href='logout.php'">
    Logout
  </button>
<?php else: ?>
  <button class="primary-button" onclick="window.location.href='register.php'">
    Get Started
  </button>
<?php endif; ?> 
    </nav>
  </header>
 