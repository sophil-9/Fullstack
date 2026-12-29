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
        @if ($username !== null)
          <li class="nav-user">Hello, {{ $username }}</li>
          <li><a href="logout.php">Logout</a></li>
        @else
          <li><a href="login.php">Login</a></li>
          <li><a href="register.php">Register</a></li>
        @endif
      </ul>
    </nav>
  </header>
