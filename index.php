<?php
require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
  [
    "title" => "HTML and CSS Basics",
    "description" => "Learn how to make web pages using HTML tags, headings, lists, images and simple CSS styling.",
    "image" => "HTML and CSS Basics.jpg",
    "alt" => "HTML code open in a text editor",
    "modules" => 7,
    "category" => [
      "Level" => "Beginner",
      "Length" => "4 weeks"
    ]
  ],
  [
    "title" => "Programming in C",
    "description" => "Covers variables, loops, functions, arrays and pointer concepts with lab programs.",
    "image" => "Programming in C.jpg",
    "alt" => "C programming code on a laptop screen",
    "modules" => 10,
    "category" => [
      "Level" => "Beginner",
      "Length" => "6 weeks"
    ]
  ],
  [
    "title" => "Database Management",
    "description" => "Introduction to relational database, ER diagram, normalisation and SQL queries.",
    "image" => "Database Management.jpg",
    "alt" => "Database management subject cover image",
    "modules" => 9,
    "category" => [
      "Level" => "Intermediate",
      "Length" => "5 weeks"
    ]
  ],
  [
    "title" => "Engineering Mathematics II",
    "description" => "Notes and solved questions on differentiation, integration and differential equations.",
    "image" => "Engineering Mathematics II.jpg",
    "alt" => "Engineering Mathematics II subject cover image",
    "modules" => 12,
    "category" => [
      "Level" => "Intermediate",
      "Length" => "7 weeks"
    ]
  ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Learning Resource Platform</title>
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
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#tutorials">Tutorials</a></li>
        <li><a href="#library">Library</a></li>
        <li><a href="#media">Multimedia</a></li>
        <li><a href="#news">Announcements</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <section class="banner" id="home">
    <div class="banner-text">
      <h2>Welcome to <span>sophil Learns</span></h2>
      <p>This website provides lecture notes, tutorials, videos and other study materials for the students of Herald
        College. Everything is collected in one place so you do not have to search here and there.</p>
      <a class="button" href="#courses">View Courses</a>
      <a class="button button2" href="#media">Watch Videos</a>
    </div>
    <figure>
      <img src="Students using the library during exam week.jpg" alt="Students reading books in the college library">
      <figcaption>Students using the library during exam week</figcaption>
    </figure>
  </section>

  <div class="container">

    <main>

      <section id="courses">
        <h2 class="heading">Popular Courses</h2>
        <p class="sub">These courses are updated every semester by our mentors.</p>

        <div class="cards">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <div class="card-content">
                <h3><?= $course["title"] ?></h3>
                <p><?= $course["description"] ?></p>
                <ul>
                  <li>Level: <?= $course["category"]["Level"] ?></li>
                  <li>Length: <?= $course["category"]["Length"] ?></li>
                  <li>Number of modules: <?= $course["modules"] ?></li>
                </ul>
                <a href="#tutorials">Open course</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner-courses">
        <h2 class="heading">Beginner Courses</h2>
        <p class="sub">Courses recommended for students who are just getting started.</p>

        <div class="cards">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <div class="card-content">
                <h3><?= $course["title"] ?></h3>
                <p><?= $course["description"] ?></p>
                <ul>
                  <li>Level: <?= $course["category"]["Level"] ?></li>
                  <li>Length: <?= $course["category"]["Length"] ?></li>
                  <li>Number of modules: <?= $course["modules"] ?></li>
                </ul>
                <a href="#tutorials">Open course</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="course-glance">
        <h2 class="heading">Course at a glance</h2>
        <p class="sub">Quick overview of all available courses and their duration.</p>

        <div class="glance-box">
          <ul class="glance-list">
            <?php foreach ($courseSummaries as $summary): ?>
              <li><?= $summary ?></li>
            <?php endforeach; ?>
          </ul>
          <p class="total-time">Total study time: <?= formatDuration($totalWeeks) ?></p>
        </div>
      </section>

      <section id="tutorials">
        <h2 class="heading">Latest Tutorials</h2>
        <p class="sub">Step by step guides you can follow in the lab.</p>

        <div class="tut-grid">

          <article class="tutorial">
            <h3>1. Making your first web page</h3>
            <p>Create a simple HTML file, add headings, paragraph, list and an image and open it in the browser.</p>
            <a href="#library">Read more</a>
          </article>

          <article class="tutorial">
            <h3>2. Introduction to Flexbox</h3>
            <p>Learn flex-direction, justify-content and align-items to place items in a row or column.</p>
            <a href="#library">Read more</a>
          </article>

          <article class="tutorial">
            <h3>3. Introduction to CSS Grid</h3>
            <p>Use grid-template-columns and gap to make a card layout that adjusts to screen size.</p>
            <a href="#library">Read more</a>
          </article>

          <article class="tutorial wide">
            <h3>4. Responsive design using media queries</h3>
            <p>In this tutorial we make the same website work on mobile, tablet and desktop. We write media queries at
              576px, 700px and 992px and change the grid columns and navigation according to the screen width. This is
              important for the final workshop project.</p>
            <a href="#library">Read more</a>
          </article>

          <article class="tutorial">
            <h3>5. How to submit assignments</h3>
            <p>Steps to rename the file, zip the folder and upload it on the college portal before deadline.</p>
            <a href="#library">Read more</a>
          </article>

        </div>
      </section>

      <section id="library">
        <h2 class="heading">Resource Library</h2>

        <div class="split">

          <div>
            <h3>Study Materials</h3>
            <ul class="list1">
              <li>Lecture notes for all first year subjects</li>
              <li>Previous year question collections</li>
              <li>Lab manuals and report templates</li>
              <li>Formula sheet for engineering mathematics</li>
            </ul>
          </div>

          <div>
            <h3>Useful Links</h3>
            <ul class="list2">
              <li><a href="#courses">Course list</a></li>
              <li><a href="#media">Video lectures</a></li>
              <li><a href="#news">Exam notices</a></li>
              <li><a href="#contact">Ask your doubts</a></li>
            </ul>
          </div>

        </div>
      </section>

      <section id="media">
        <h2 class="heading">Multimedia</h2>
        <p class="sub">Video and audio materials for better understanding.</p>

        <div class="media">

          <article class="media-box">
            <h3>Video:
              How WIFI Actually Works.</h3>
            <video width="100%" controls>
              <source src="How WIFI Actually Works..mp4" type="video/mp4">
              Your browser does not support video tag.
            </video>
            <p>A short explanation about how wifi actually works.</p>
          </article>

          <article class="media-box">
            <h3>Audio: Study tips podcast</h3>
            <figure>
              <img src="Study_tips_podcast_thumbnail.jpg"
                alt="Microphone and headphones used for recording podcast">
              <figcaption>Recorded by the student counselling club</figcaption>
            </figure>
            <audio controls>
              <source src="Study_tips_podcast.mp3" type="audio/mpeg">
              Your browser does not support audio tag.
            </audio>
            <p>Mentors talk about exam preparation and time management.</p>
          </article>

        </div>
      </section>

      <section id="news">
        <h2 class="heading">Announcements</h2>

        <article class="notice">
          <strong>28 Nov 2026</strong>
          <div>
            <h3>Mid-term revision classes start from Monday</h3>
            <p>Free revision classes will be held in Lab 3 from 4 PM to 6 PM. Please bring your college ID card.</p>
          </div>
        </article>

        <article class="notice">
          <strong>22 Nov 2026</strong>
          <div>
            <h3>New tutorials added in library</h3>
            <p>Responsive design and git basics tutorials are now available with practice files.</p>
          </div>
        </article>
      </section>

    </main>

    <aside>

      <div class="widget">
        <h3>Search</h3>
        <form action="#" method="get">
          <input type="text" name="search" placeholder="Search notes...">
          <button type="submit">Go</button>
        </form>
      </div>

      <div class="widget">
        <h3>Categories</h3>
        <ul class="cats">
          <li><a href="#courses">Web Development</a></li>
          <li><a href="#courses">Programming</a></li>
          <li><a href="#courses">Database</a></li>
          <li><a href="#library">Notes and Guides</a></li>
          <li><a href="#media">Videos</a></li>
        </ul>
      </div>

      <div class="widget">
        <h3>Upcoming Events</h3>
        <p><b>02 Dec</b> - Web development workshop, Lab 3</p>
        <p><b>07 Dec</b> - Career counselling, Hall A</p>
        <p><b>14 Dec</b> - Project exhibition, Auditorium</p>
      </div>

      <div class="widget">
        <h3>Study Tips</h3>
        <ol class="tips">
          <li>Study for 25 minutes then take a short break.</li>
          <li>Write the summary from your memory.</li>
          <li>Revise after 1 day, 3 days and 1 week.</li>
        </ol>
      </div>

      <div class="widget">
        <h3>Quick Help</h3>
        <p>You can ask your doubts to mentors from Sunday to Friday, 2 PM to 5 PM.</p>
        <a class="button" href="#contact">Ask a Mentor</a>
      </div>

    </aside>

  </div>

  <footer id="contact">
    <div class="footer-grid">

      <div>
        <h3>About</h3>
        <p>sophil Learns is made by students for students. It contains notes, tutorials and media collected during the
          Week 2 workshop.</p>
      </div>

      <div>
        <h3>Pages</h3>
        <ul>
          <li><a href="#home">Home</a></li>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#tutorials">Tutorials</a></li>
          <li><a href="#library">Library</a></li>
        </ul>
      </div>

      <div>
        <h3>Help</h3>
        <ul>
          <li><a href="#news">Notice board</a></li>
          <li><a href="#home">FAQ</a></li>
          <li><a href="#home">Feedback</a></li>
        </ul>
      </div>

      <div>
        <h3>Contact Us</h3>
        <address>
          Herald College, Kathmandu<br>
          study@heraldcollege.edu.np<br>
          01-4112345
        </address>
      </div>

    </div>
    <p class="copyright">© 2026 sophil Learns | Made for Week 2 Workshop</p>
  </footer>

</body>

</html>
