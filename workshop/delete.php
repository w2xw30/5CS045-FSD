<?php
require 'authcheck.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';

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

echo $blade->run('delete', [
  'record' => $record,
  'error'  => $error,
]);
