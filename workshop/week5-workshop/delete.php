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
    'SELECT course_id, title, image FROM Course WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();
if (!$course) {
    http_response_code(404);
    exit('Record not found.');
}

$error = '';

// Deleting only happens on POST, never from a plain link.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Course WHERE course_id = :id');
        $del->execute(['id' => $id]);

        if (!empty($course['image'])) {
            $path = __DIR__ . '/uploads/' . basename($course['image']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted. It may still be in use.';
    }
}

$pageTitle = 'Delete course | sophil Learns';
require __DIR__ . '/header.php';
?>

  <div class="container single">
    <main>
      <h2 class="heading">Delete course</h2>

      <?php if ($error): ?>
        <p class="errors error"><?= h($error) ?></p>
      <?php endif; ?>

      <p>Are you sure you want to delete <strong><?= h($course['title']) ?></strong>?</p>

      <form method="post" class="delete-form">
        <button type="submit" class="button danger">Yes, delete</button>
        <a href="index.php">Cancel</a>
      </form>
    </main>
  </div>

<?php require __DIR__ . '/footer.php'; ?>
