<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        // username already taken?
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
            $stmt->execute([$username, $hash]);
            header('Location: login.php');
            exit;
        }
    }
}

$pageTitle = 'Register | sophil Learns';
require __DIR__ . '/header.php';
?>

  <div class="container single">
    <main>
      <h2 class="heading">Register</h2>

      <?php if ($error): ?>
        <p class="errors"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <form method="post" class="course-form">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Username">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Password">

        <button type="submit" class="button">Register</button>
      </form>
    </main>
  </div>

<?php require __DIR__ . '/footer.php'; ?>
