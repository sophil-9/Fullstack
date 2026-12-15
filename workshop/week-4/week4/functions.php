<?php

/** Escape a value for safe printing inside HTML. */
function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function formatDuration($weeks)
{
    $weeks = (int) $weeks;
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

/**
 * URL of a course image. Uploaded files live in uploads/, the original
 * Week 2 cover images live next to index.php. Falls back to a placeholder.
 */
function courseImageUrl($file): string
{
    if (!empty($file)) {
        $name = basename((string) $file);
        if (is_file(__DIR__ . '/uploads/' . $name)) {
            return 'uploads/' . rawurlencode($name);
        }
        if (is_file(__DIR__ . '/' . $name)) {
            return rawurlencode($name);
        }
    }
    return 'images/placeholder.png';
}

/**
 * Server-side validation shared by add.php and edit.php.
 * Returns [errors, cleaned values]. Values stay strings so the form can
 * show exactly what the user typed.
 */
function validateCourseInput(PDO $pdo, array $post): array
{
    $v = [
        'title'          => trim($post['title'] ?? ''),
        'description'    => trim($post['description'] ?? ''),
        'image_alt'      => trim($post['image_alt'] ?? ''),
        'module_count'   => trim($post['module_count'] ?? ''),
        'duration_weeks' => trim($post['duration_weeks'] ?? ''),
        'level_id'       => trim($post['level_id'] ?? ''),
    ];
    $errors = [];

    // Lengths match the VARCHAR sizes in the Course table.
    if ($v['title'] === '' || mb_strlen($v['title']) > 100) {
        $errors[] = 'Title is required and must be at most 100 characters.';
    }
    if (mb_strlen($v['description']) > 255) {
        $errors[] = 'Description must be at most 255 characters.';
    }
    if (mb_strlen($v['image_alt']) > 150) {
        $errors[] = 'Image description must be at most 150 characters.';
    }

    $range = ['options' => ['min_range' => 1, 'max_range' => 100]];
    if (filter_var($v['module_count'], FILTER_VALIDATE_INT, $range) === false) {
        $errors[] = 'Number of modules must be a whole number from 1 to 100.';
    }
    if (filter_var($v['duration_weeks'], FILTER_VALIDATE_INT, $range) === false) {
        $errors[] = 'Length must be a whole number of weeks from 1 to 100.';
    }

    $levelId = filter_var($v['level_id'], FILTER_VALIDATE_INT);
    if ($levelId === false || $levelId < 1) {
        $errors[] = 'Please choose a valid level.';
    } else {
        $check = $pdo->prepare(
            'SELECT COUNT(*) FROM CourseLevel WHERE level_id = :id'
        );
        $check->execute(['id' => $levelId]);
        if (!$check->fetchColumn()) {
            $errors[] = 'Please choose an existing level.';
        }
    }

    return [$errors, $v];
}
