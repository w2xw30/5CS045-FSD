<?php
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/session_config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        // username already taken?
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );
            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}

$pageTitle = 'Register - PodzStudy';
?>
<link rel="stylesheet" href="style.css">
<main class="form-page auth-page">
  <h1>Register</h1>

  <?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="post">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" placeholder="Username" autocomplete="username">

    <label for="password">Password</label>
    <input type="password" id="password" name="password" placeholder="Password" autocomplete="new-password">

    <div class="form-actions">
      <button type="submit" class="primary-button">Register</button>
    </div>

    <p class="auth-switch">
      <span>Already have an account?</span>
      <a href="login.php">Sign In</a>
    </p>
  </form>
</main>
