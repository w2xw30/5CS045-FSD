<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 6;

$categories = $pdo->query('SELECT category_id, category_name FROM category ORDER BY category_name')->fetchAll();

$where = [];
$params = [];

if ($search !== '') {
  $where[] = 'g.title LIKE :search';
  $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
  $where[] = 'g.category_id = :filter';
  $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM study_guide g
             INNER JOIN category c ON g.category_id = c.category_id
             INNER JOIN popularity_level l ON g.level_id = l.level_id';
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT g.guide_id, g.title, g.description, g.downloads, g.guide_image,
               c.category_name, l.level_name'
     . $fromSql . $whereSql
     . ' ORDER BY g.guide_id DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
  $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

$totalDownloads = array_sum(array_column($rows, 'downloads'));

$podStmt = $pdo->prepare(
  'SELECT pod_id, title, description, audio_ogg, audio_mp3
   FROM pod
   ORDER BY pod_id'
);
$podStmt->execute();
$pods = $podStmt->fetchAll();

echo $blade->run('index', [
  'search'         => $search,
  'filter'         => $filter,
  'page'           => $page,
  'totalPages'     => $totalPages,
  'categories'     => $categories,
  'rows'           => $rows,
  'totalDownloads' => $totalDownloads,
  'pods'           => $pods,
]);
