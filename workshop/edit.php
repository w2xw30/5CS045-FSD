<?php
require 'authcheck.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
  header('Location: index.php');
  exit;
}

$stmt = $pdo->prepare(
  'SELECT guide_id, title, description, downloads, guide_image, category_id, level_id
   FROM study_guide WHERE guide_id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
  exit('Record not found.');
}

$categories = $pdo->query('SELECT category_id, category_name FROM category ORDER BY category_name')->fetchAll();
$levels = $pdo->query('SELECT level_id, level_name FROM popularity_level ORDER BY level_id')->fetchAll();

$errors = [];
$title = $record['title'];
$description = $record['description'] ?? '';
$downloads = (string) $record['downloads'];
$categoryId = $record['category_id'];
$levelId = $record['level_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $downloads = trim($_POST['downloads'] ?? '');
  $categoryId = $_POST['category_id'] ?? '';
  $levelId = $_POST['level_id'] ?? '';

  if ($title === '' || mb_strlen($title) > 120) {
    $errors[] = 'Title is required and must be 120 characters or fewer.';
  }

  if (mb_strlen($description) > 1000) {
    $errors[] = 'Description must be 1000 characters or fewer.';
  }

  $downloadsInt = filter_var($downloads, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
  if ($downloadsInt === false) {
    $errors[] = 'Downloads must be a whole number (0 or more).';
  }

  if (!in_array($categoryId, array_column($categories, 'category_id'))) {
    $errors[] = 'Please choose a valid category.';
  }

  if (!in_array($levelId, array_column($levels, 'level_id'))) {
    $errors[] = 'Please choose a valid popularity level.';
  }

  $maxSize = 2 * 1024 * 1024; // 2 MB
  $allowed = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
  ];
  $imageFile = null;
  $imagePath = null;
  $mime = null;
  $file = $_FILES['file'] ?? null;

  if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
      $errors[] = 'The upload failed. Please try again.';
    } elseif ($file['size'] > $maxSize) {
      $errors[] = 'File is too large (maximum 2 MB).';
    } else {
      $finfo = new finfo(FILEINFO_MIME_TYPE);
      $mime = $finfo->file($file['tmp_name']);
      if (!isset($allowed[$mime])) {
        $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        $mime = null;
      }
    }
  }

  if (!$errors && $mime !== null) {
    $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $imagePath = __DIR__ . '/uploads/' . $imageFile;
    if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
      $errors[] = 'The image could not be saved.';
      $imageFile = null;
      $imagePath = null;
    }
  }

  if (!$errors) {
    try {
      $stmt = $pdo->prepare(
        'UPDATE study_guide
         SET title = :title,
             description = :description,
             downloads = :downloads,
             guide_image = COALESCE(:image, guide_image),
             category_id = :category_id,
             level_id = :level_id
         WHERE guide_id = :id'
      );
      $stmt->execute([
        'title'       => $title,
        'description' => $description,
        'downloads'   => $downloadsInt,
        'image'       => $imageFile, 
        'category_id' => $categoryId,
        'level_id'    => $levelId,
        'id'          => $id,
      ]);

      if ($imageFile !== null && !empty($record['guide_image'])) {
        $oldPath = __DIR__ . '/uploads/' . basename($record['guide_image']);
        if (is_file($oldPath)) {
          unlink($oldPath);
        }
      }

      header('Location: index.php');
      exit;
    } catch (PDOException $e) {
      if ($imagePath !== null && is_file($imagePath)) {
        unlink($imagePath);
      }
      error_log($e->getMessage());
      $errors[] = 'The record could not be saved. Please try again.';
    }
  }
}

echo $blade->run('edit', [
  'errors'      => $errors,
  'title'       => $title,
  'description' => $description,
  'downloads'   => $downloads,
  'categoryId'  => $categoryId,
  'levelId'     => $levelId,
  'categories'  => $categories,
  'levels'      => $levels,
]);
