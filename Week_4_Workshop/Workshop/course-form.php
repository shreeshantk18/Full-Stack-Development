<?php require_once __DIR__ . '/course-data.php'; ?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= escapeText($heading) ?> | LearnHub</title><link rel="stylesheet" href="style.css"></head>
<body><header class="header"><a class="logo" href="index.php">Learn<span>Hub</span></a><nav class="nav-links"><a href="courses.php">Courses</a></nav></header>
<main class="section"><h1><?= escapeText($heading) ?></h1>
<?php if ($errors): ?><ul class="form-errors"><?php foreach ($errors as $error): ?><li><?= escapeText($error) ?></li><?php endforeach; ?></ul><?php endif; ?>
<?php require __DIR__ . '/course-fields.php'; ?></main>
</body></html>
