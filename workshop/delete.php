<?php
require 'authcheck.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
  header('Location: index.php');
  exit;
}

$stmt = $pdo->prepare('SELECT guide_id, title, guide_image FROM study_guide WHERE guide_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
  exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $del = $pdo->prepare('DELETE FROM study_guide WHERE guide_id = :id');
    $del->execute(['id' => $id]);

    if (!empty($record['guide_image'])) {
      $path = __DIR__ . '/uploads/' . basename($record['guide_image']);
      if (is_file($path)) {
        unlink($path);
      }
    }

    header('Location: index.php');
    exit;
  } catch (PDOException $e) {
    error_log($e->getMessage());
    $error = 'This record could not be deleted.';
  }
}

$pageTitle = 'Delete Study Guide - PodzStudy';
require __DIR__ . '/header.php';
?>

<main class="form-page">
  <h1>Delete Study Guide</h1>

  <?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <p>Are you sure you want to delete
    <strong><?= htmlspecialchars($record['title']) ?></strong>?</p>

  <form method="post">
    <div class="form-actions">
      <button type="submit" class="primary-button">Yes, delete</button>
      <a href="index.php">Cancel</a>
    </div>
  </form>
</main>

<?php require __DIR__ . '/footer.php'; ?>