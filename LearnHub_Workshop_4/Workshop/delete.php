<?php
require __DIR__ . '/course-data.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$course = $id ? courseById($pdo, $id) : null;
if (!$course) { http_response_code(404); exit('Course not found.'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM courses WHERE course_id = ?');
    $stmt->execute([$id]);
    header('Location: courses.php');
    exit;
}
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>Delete course | LearnHub</title><link rel="stylesheet" href="style.css"></head>
<body><main class="section"><h1>Delete course</h1>
<p>Are you sure you want to delete <?= escapeText($course['course_title']) ?>? Related resources will become general resources.</p>
<form method="post"><button type="submit">Confirm delete</button> <a href="courses.php">Cancel</a></form>
</main></body></html>
