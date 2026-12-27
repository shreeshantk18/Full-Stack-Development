<?php
require __DIR__ . '/course-data.php';
$search = trim($_GET['search'] ?? '');
$level = $_GET['level'] ?? '';
$levels = ['Beginner', 'Intermediate', 'Advanced'];
if (!in_array($level, $levels, true)) $level = '';
$where = [];
$params = [];
if ($search !== '') {
    $where[] = '(c.course_title LIKE ? OR c.description LIKE ?)';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}
if ($level !== '') {
    $where[] = 'c.level = ?';
    $params[] = $level;
}
$condition = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$count = $pdo->prepare('SELECT COUNT(*) FROM courses c' . $condition);
$count->execute($params);
$total = (int)$count->fetchColumn();
$perPage = 3;
$pages = max(1, (int)ceil($total / $perPage));
$page = min($pages, max(1, (int)($_GET['page'] ?? 1)));
$offset = ($page - 1) * $perPage;
$stmt = $pdo->prepare('SELECT c.*, cat.category_name FROM courses c JOIN course_categories cat ON cat.category_id=c.category_id' . $condition . ' ORDER BY c.course_id LIMIT ' . $perPage . ' OFFSET ' . $offset);
$stmt->execute($params);
$courses = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Courses | LearnHub</title><link rel="stylesheet" href="style.css"></head>
<body>
<header class="header"><a class="logo" href="index.php">Learn<span>Hub</span></a><nav class="nav-links"><a href="index.php">Home</a><a href="courses.php">Courses</a><a href="resources.php">Resources</a></nav><a class="header-button" href="add.php">Add course</a></header>
<main class="section">
<div class="section-heading"><h1>Explore Courses</h1></div>
<form method="get" class="course-tools">
<label>Search <input name="search" value="<?= escapeText($search) ?>" placeholder="Course title or description"></label>
<label>Level <select name="level"><option value="">All levels</option>
<?php foreach ($levels as $l): ?><option <?= $l === $level ? 'selected' : '' ?>><?= escapeText($l) ?></option><?php endforeach; ?>
</select></label>
<button type="submit">Search</button> <a href="courses.php">Reset</a>
</form>
<div class="course-container">
<?php if (!$courses): ?><p>No records found.</p><?php endif; ?>
<?php foreach ($courses as $c): ?>
<article class="course-card">
<?php if ($c['image_url']): ?><img class="course-image" onerror="this.onerror=null;this.src='course-placeholder.svg'" src="<?= escapeText($c['image_url']) ?>" alt="<?= escapeText($c['image_alt']) ?>"><?php endif; ?>
<span class="card-category"><?= escapeText($c['category_name']) ?> · <?= escapeText($c['level']) ?></span>
<h2><?= escapeText($c['course_title']) ?></h2><p><?= escapeText($c['description']) ?></p>
<p><?= (int)$c['duration_weeks'] ?> weeks</p>
<a class="card-link" href="edit.php?id=<?= (int)$c['course_id'] ?>">Edit</a>
<a class="card-link" href="delete.php?id=<?= (int)$c['course_id'] ?>">Delete</a>
</article>
<?php endforeach; ?>
</div>
<nav class="course-tools" aria-label="Pages">
<?php for ($n=1; $n <= $pages; $n++): ?>
<a <?= $n === $page ? 'aria-current="page"' : '' ?> href="?<?= escapeText(http_build_query(['search'=>$search,'level'=>$level,'page'=>$n])) ?>"><?= $n ?></a>
<?php endfor; ?>
</nav>
</main></body></html>
