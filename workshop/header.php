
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
        <li><a href="add.php">Add Study Guide</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
      <button class="primary-button">
        Get Started
      </button>
 
    </nav>
  </header>
 