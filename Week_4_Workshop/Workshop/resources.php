<?php
require __DIR__ . '/course-data.php';
$resources = $pdo->query('SELECT r.resource_title, r.description, r.resource_url, c.course_title, t.type_name FROM learning_resources r LEFT JOIN courses c ON c.course_id=r.course_id JOIN resource_types t ON t.resource_type_id=r.resource_type_id ORDER BY r.resource_id')->fetchAll();
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Resources | LearnHub</title><link rel="stylesheet" href="style.css"></head>
<body><header class="header"><a class="logo" href="index.php">Learn<span>Hub</span></a><nav class="nav-links"><a href="courses.php">Courses</a><a href="resources.php">Resources</a></nav></header>
<main class="section"><h1>Learning resources</h1><div class="course-container">
<?php if (!$resources): ?><p>No records found.</p><?php endif; ?>
<?php foreach ($resources as $r): ?><article class="course-card">
<span class="card-category"><?= escapeText($r['type_name']) ?></span>
<h2><?= escapeText($r['resource_title']) ?></h2>
<p><?= escapeText($r['course_title'] ?? 'General resource') ?></p>
<p><?= escapeText($r['description']) ?></p>
<?php if ($r['resource_url']): ?><a class="card-link" href="<?= escapeText($r['resource_url']) ?>">Open resource</a><?php endif; ?>
</article><?php endforeach; ?>
</div></main></body></html>
