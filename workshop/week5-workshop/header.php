<?php
// Shared <head>, header and navigation. Set $pageTitle before including.
$pageTitle = $pageTitle ?? 'Student Learning Resource Platform';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($pageTitle) ?></title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <header>
    <div class="logo">
      <div>
        <h1>sophil Learns</h1>
        <p>Student Learning Resource Platform</p>
      </div>
    </div>

    <nav>
      <ul class="nav-list">
        <li><a href="index.php#home">Home</a></li>
        <li><a href="index.php#courses">Courses</a></li>
        <li><a href="add.php">Add Course</a></li>
        <li><a href="index.php#tutorials">Tutorials</a></li>
        <li><a href="index.php#library">Library</a></li>
        <li><a href="index.php#media">Multimedia</a></li>
        <li><a href="index.php#news">Announcements</a></li>
        <li><a href="index.php#contact">Contact</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
          <li><a href="logout.php">Logout</a></li>
        <?php else: ?>
          <li><a href="login.php">Login</a></li>
          <li><a href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </header>
