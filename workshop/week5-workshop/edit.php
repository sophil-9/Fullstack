<?php
require __DIR__ . '/auth_check.php'; // sends logged out users to login
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT course_id, level_id, title, description, image, image_alt,
            module_count, duration_weeks
     FROM Course WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();
if (!$course) {
    http_response_code(404);
    exit('Record not found.');
}

$errors = [];
$form = [
    'title'          => (string) $course['title'],
    'description'    => (string) ($course['description'] ?? ''),
    'image_alt'      => (string) ($course['image_alt'] ?? ''),
    'module_count'   => (string) $course['module_count'],
    'duration_weeks' => (string) $course['duration_weeks'],
    'level_id'       => (string) $course['level_id'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$errors, $form] = validateCourseInput($pdo, $_POST);

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $imageFile = null;
    $uploadedPath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    // 1. Validate only. Nothing is saved yet.
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } elseif ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']); // the real type
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // 2. Move the file only when every check has passed.
    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $uploadedPath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $uploadedPath = null;
        }
    }

    // 3. Save to the database.
    if (!$errors) {
        try {
            $upd = $pdo->prepare(
                'UPDATE Course
                 SET level_id = :level, title = :title, description = :description,
                     image_alt = :alt, module_count = :modules,
                     duration_weeks = :weeks,
                     image = COALESCE(:image, image)
                 WHERE course_id = :id'
            );
            $upd->execute([
                'level'       => (int) $form['level_id'],
                'title'       => $form['title'],
                'description' => $form['description'] === '' ? null : $form['description'],
                'alt'         => $form['image_alt'] === '' ? null : $form['image_alt'],
                'modules'     => (int) $form['module_count'],
                'weeks'       => (int) $form['duration_weeks'],
                'image'       => $imageFile, // NULL = keep the current image
                'id'          => $id,
            ]);

            // The update worked: now remove the old uploaded image, if a new one was saved.
            if ($imageFile !== null && !empty($course['image'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($course['image']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath); // remove the unused new upload
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

// The levels for the dropdown
$levels = $pdo->query(
    'SELECT level_id, level_name FROM CourseLevel ORDER BY level_id'
)->fetchAll();

$currentImage = $course['image'];
$pageTitle = 'Edit course | sophil Learns';
$buttonText = 'Save changes';
require __DIR__ . '/header.php';
?>

  <div class="container single">
    <main>
      <h2 class="heading">Edit course</h2>
      <p class="sub">Leave the image field empty to keep the current image.</p>
      <?php require __DIR__ . '/course_form.php'; ?>
    </main>
  </div>

<?php require __DIR__ . '/footer.php'; ?>
