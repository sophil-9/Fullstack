<?php
require __DIR__ . '/auth_check.php'; // sends logged out users to login
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$errors = [];
$form = [
    'title' => '', 'description' => '', 'image_alt' => '',
    'module_count' => '', 'duration_weeks' => '', 'level_id' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Validate the text fields (server side).
    [$errors, $form] = validateCourseInput($pdo, $_POST);

    // 2. Secure image upload: validate first, move only if everything passed.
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
            $stmt = $pdo->prepare(
                'INSERT INTO Course
                   (level_id, title, description, image, image_alt, module_count, duration_weeks)
                 VALUES
                   (:level, :title, :description, :image, :alt, :modules, :weeks)'
            );
            $stmt->execute([
                'level'       => (int) $form['level_id'],
                'title'       => $form['title'],
                'description' => $form['description'] === '' ? null : $form['description'],
                'image'       => $imageFile, // NULL when no file was chosen
                'alt'         => $form['image_alt'] === '' ? null : $form['image_alt'],
                'modules'     => (int) $form['module_count'],
                'weeks'       => (int) $form['duration_weeks'],
            ]);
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

$pageTitle = 'Add course | sophil Learns';
$buttonText = 'Add course';
require __DIR__ . '/header.php';
?>

  <div class="container single">
    <main>
      <h2 class="heading">Add a course</h2>
      <p class="sub">Fill in the details below. Only the title, level, modules and length are required.</p>
      <?php require __DIR__ . '/course_form.php'; ?>
    </main>
  </div>

<?php require __DIR__ . '/footer.php'; ?>
