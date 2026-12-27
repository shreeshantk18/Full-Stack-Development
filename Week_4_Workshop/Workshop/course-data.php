<?php
require_once __DIR__ . '/connect.php';

function courseCategories(PDO $pdo): array {
    return $pdo->query('SELECT category_id, category_name FROM course_categories ORDER BY category_name')->fetchAll();
}

function courseById(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare('SELECT * FROM courses WHERE course_id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

require_once __DIR__ . '/course-helpers.php';

function saveCourse(PDO $pdo, array $v, ?int $id = null): void {
    $params = [$v['category_id'], $v['course_title'], $v['description'], $v['level'],
        (int)$v['duration_weeks'], $v['image_url'], $v['image_alt']];
    if ($id === null) {
        $stmt = $pdo->prepare('INSERT INTO courses (category_id, course_title, description, level, duration_weeks, image_url, image_alt) VALUES (?, ?, ?, ?, ?, ?, ?)');
    } else {
        $stmt = $pdo->prepare('UPDATE courses SET category_id=?, course_title=?, description=?, level=?, duration_weeks=?, image_url=?, image_alt=? WHERE course_id=?');
        $params[] = $id;
    }
    $stmt->execute($params);
}
