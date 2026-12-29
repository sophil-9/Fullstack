<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/blade.php';

// ---- Search, filter and pagination (all done in SQL) ----
$search  = trim($_GET['q'] ?? '');
$levelId = filter_var($_GET['level'] ?? '', FILTER_VALIDATE_INT);
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 3;

$where  = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.title LIKE :search';
    // escape % and _ so the visitor's text is matched literally
    $params['search'] = '%' . addcslashes($search, '%_\\') . '%';
}
if ($levelId !== false && $levelId > 0) {
    $where[] = 'c.level_id = :level';
    $params['level'] = $levelId;
}

// $where holds only fixed SQL text; every user value is bound below.
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM Course c
              INNER JOIN CourseLevel l ON c.level_id = l.level_id';

// Count with the SAME FROM, JOIN and WHERE.
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));

// Fix an out-of-range page before working out the offset.
$page   = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT c.course_id, c.title, c.description, c.image, c.image_alt,
               c.module_count, c.duration_weeks, l.level_name'
     . $fromSql . $whereSql
     . ' ORDER BY c.course_id'
     . ' LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();

// The levels for the filter dropdown
$levels = $pdo->query(
    'SELECT level_id, level_name FROM CourseLevel ORDER BY level_id'
)->fetchAll();

// "Course at a glance": every course, not only the current page
$glance = $pdo->query(
    'SELECT title, duration_weeks FROM Course ORDER BY course_id'
)->fetchAll();
$totalWeeks = (int) $pdo->query(
    'SELECT COALESCE(SUM(duration_weeks), 0) FROM Course'
)->fetchColumn();

// Page links that keep the search and filter values
$pageLinks = [];
for ($i = 1; $i <= $totalPages; $i++) {
    $linkParams = ['page' => $i];
    if ($search !== '') {
        $linkParams['q'] = $search;
    }
    if ($levelId !== false && $levelId > 0) {
        $linkParams['level'] = $levelId;
    }
    $pageLinks[] = ['number' => $i, 'url' => 'index.php?' . http_build_query($linkParams) . '#courses'];
}

echo $blade->run('index', [
    'search'     => $search,
    'levelId'    => $levelId,
    'levels'     => $levels,
    'courses'    => $courses,
    'page'       => $page,
    'pageLinks'  => $pageLinks,
    'glance'     => $glance,
    'totalWeeks' => $totalWeeks,
]);
