<?php
require __DIR__ . '/course-data.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$course = $id ? courseById($pdo, $id) : null;
if (!$course) { http_response_code(404); exit('Course not found.'); }
$categories = courseCategories($pdo);
$values = $course;
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values = courseValues($_POST);
    $errors = courseErrors($values, $categories);
    if (!$errors) {
        saveCourse($pdo, $values, $id);
        header('Location: courses.php');
        exit;
    }
}
$heading = 'Edit course';
$button = 'Save changes';
require __DIR__ . '/course-form.php';
