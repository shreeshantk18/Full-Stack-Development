<?php
function escapeText($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function courseValues(array $input): array {
    return [
        'course_title' => trim($input['course_title'] ?? ''),
        'description' => trim($input['description'] ?? ''),
        'category_id' => (int)($input['category_id'] ?? 0),
        'level' => $input['level'] ?? '',
        'duration_weeks' => $input['duration_weeks'] ?? '',
        'image_url' => trim($input['image_url'] ?? ''),
        'image_alt' => trim($input['image_alt'] ?? ''),
    ];
}

function courseErrors(array $values, array $categories): array {
    $errors = [];
    if ($values['course_title'] === '' || mb_strlen($values['course_title']) > 120) {
        $errors[] = 'Enter a course title of up to 120 characters.';
    }
    if ($values['description'] === '') $errors[] = 'Enter a description.';
    if (!in_array($values['category_id'], array_map('intval', array_column($categories, 'category_id')), true)) {
        $errors[] = 'Choose an existing category.';
    }
    if (!in_array($values['level'], ['Beginner', 'Intermediate', 'Advanced'], true)) {
        $errors[] = 'Choose a valid level.';
    }
    $weeks = filter_var($values['duration_weeks'], FILTER_VALIDATE_INT);
    if ($weeks === false || $weeks < 1 || $weeks > 255) $errors[] = 'Duration must be between 1 and 255 weeks.';
    if (mb_strlen($values['image_url']) > 500 || mb_strlen($values['image_alt']) > 200) {
        $errors[] = 'The image address or description is too long.';
    }
    return $errors;
}

