<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // find the user
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();
    // correct password? then log in
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: index.php');
        exit;
    }
    $error = 'Incorrect username or password.';
}

$pageTitle = 'Login | sophil Learns';
require __DIR__ . '/header.php';
?>

  <div class="container single">
    <main>
      <h2 class="heading">Login</h2>

      <?php if ($error): ?>
        <p class="errors"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <form method="post" class="course-form">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Username">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Password">

        <button type="submit" class="button">Login</button>
      </form>
    </main>
  </div>

<?php require __DIR__ . '/footer.php'; ?>
