<?php
require __DIR__ . '/course-data.php';
$categories = courseCategories($pdo);
$values = courseValues($_POST);
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = courseErrors($values, $categories);
    if (!$errors) {
        saveCourse($pdo, $values);
        header('Location: index.php?added=1#courses');
        exit;
    }
}
$heading = 'Add course';
$button = 'Add course';
require __DIR__ . '/course-form.php';
