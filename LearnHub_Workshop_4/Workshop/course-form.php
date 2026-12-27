<?php require_once __DIR__ . '/course-data.php'; ?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= escapeText($heading) ?> | LearnHub</title><link rel="stylesheet" href="style.css"></head>
<body><header class="header"><a class="logo" href="index.php">Learn<span>Hub</span></a><nav class="nav-links"><a href="courses.php">Courses</a></nav></header>
<main class="section"><h1><?= escapeText($heading) ?></h1>
<?php if ($errors): ?><ul class="form-errors"><?php foreach ($errors as $error): ?><li><?= escapeText($error) ?></li><?php endforeach; ?></ul><?php endif; ?>
<form method="post" class="course-form">
<label>Course title <input name="course_title" maxlength="120" required value="<?= escapeText($values['course_title']) ?>"></label>
<label>Description <textarea name="description" required><?= escapeText($values['description']) ?></textarea></label>
<label>Category <select name="category_id" required><option value="">Choose category</option>
<?php foreach ($categories as $cat): ?><option value="<?= (int)$cat['category_id'] ?>" <?= (int)$cat['category_id'] === (int)$values['category_id'] ? 'selected' : '' ?>><?= escapeText($cat['category_name']) ?></option><?php endforeach; ?>
</select></label>
<label>Level <select name="level" required>
<?php foreach (['Beginner','Intermediate','Advanced'] as $level): ?><option <?= $level === $values['level'] ? 'selected' : '' ?>><?= escapeText($level) ?></option><?php endforeach; ?>
</select></label>
<label>Duration in weeks <input type="number" name="duration_weeks" min="1" max="255" required value="<?= escapeText($values['duration_weeks']) ?>"></label>
<label>Image URL <input name="image_url" maxlength="500" value="<?= escapeText($values['image_url']) ?>"></label>
<label>Image description <input name="image_alt" maxlength="200" value="<?= escapeText($values['image_alt']) ?>"></label>
<button type="submit"><?= escapeText($button) ?></button> <a href="courses.php">Cancel</a>
</form></main></body></html>
