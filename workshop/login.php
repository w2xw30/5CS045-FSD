<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/session_config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // find the user
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();

    // correct password? then log in
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}

$pageTitle = 'Login - PodzStudy';
?>
<link rel="stylesheet" href="style.css">
<main class="form-page auth-page">
  <h1>Login</h1>

  <?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="post">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" placeholder="Username" autocomplete="username">

    <label for="password">Password</label>
    <input type="password" id="password" name="password" placeholder="Password" autocomplete="current-password">

    <div class="form-actions">
      <button type="submit" class="primary-button">Login</button>
    </div>

    <p class="auth-switch">
      <span>Don't have an account?</span>
      <a href="register.php">Register</a>
    </p>
  </form>
</main>
