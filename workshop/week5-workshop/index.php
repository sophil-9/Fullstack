<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

// ---- Search, filter and pagination (all done in SQL) ----
$search  = trim($_GET['q'] ?? '');
$levelId = filter_var($_GET['level'] ?? '', FILTER_VALIDATE_INT);
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 3;

$where  = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.title LIKE :search';
    // escape % and _ so the visitor's text is matched literally
    $params['search'] = '%' . addcslashes($search, '%_\\') . '%';
}
if ($levelId !== false && $levelId > 0) {
    $where[] = 'c.level_id = :level';
    $params['level'] = $levelId;
}

// $where holds only fixed SQL text; every user value is bound below.
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM Course c
              INNER JOIN CourseLevel l ON c.level_id = l.level_id';

// Count with the SAME FROM, JOIN and WHERE.
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));

// Fix an out-of-range page before working out the offset.
$page   = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT c.course_id, c.title, c.description, c.image, c.image_alt,
               c.module_count, c.duration_weeks, l.level_name'
     . $fromSql . $whereSql
     . ' ORDER BY c.course_id'
     . ' LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();

// The levels for the filter dropdown
$levels = $pdo->query(
    'SELECT level_id, level_name FROM CourseLevel ORDER BY level_id'
)->fetchAll();

// "Course at a glance": every course, not only the current page
$glance = $pdo->query(
    'SELECT title, duration_weeks FROM Course ORDER BY course_id'
)->fetchAll();
$totalWeeks = (int) $pdo->query(
    'SELECT COALESCE(SUM(duration_weeks), 0) FROM Course'
)->fetchColumn();

$pageTitle = 'Student Learning Resource Platform';
require __DIR__ . '/header.php';
?>

  <section class="banner" id="home">
    <div class="banner-text">
      <h2>Welcome to <span>sophil Learns</span></h2>
      <p>This website provides lecture notes, tutorials, videos and other study materials for the students of Herald
        College. Everything is collected in one place so you do not have to search here and there.</p>
      <a class="button" href="#courses">View Courses</a>
      <a class="button button2" href="#media">Watch Videos</a>
    </div>
    <figure>
      <img src="Students_using_the_library_during_exam_week.jpg" alt="Students reading books in the college library">
      <figcaption>Students using the library during exam week</figcaption>
    </figure>
  </section>

  <div class="container">

    <main>

      <section id="courses">
        <h2 class="heading">Popular Courses</h2>
        <p class="sub">These courses are updated every semester by our mentors.
          <a href="add.php">+ Add a course</a></p>

        <form method="get" action="index.php#courses" class="filter-form">
          <input type="search" name="q" placeholder="Search courses" value="<?= h($search) ?>">
          <select name="level">
            <option value="">All levels</option>
            <?php foreach ($levels as $l): ?>
              <option value="<?= (int) $l['level_id'] ?>" <?= (int) $l['level_id'] === $levelId ? 'selected' : '' ?>>
                <?= h($l['level_name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="button">Search</button>
          <a href="index.php#courses">Reset</a>
        </form>

        <div class="cards">
          <?php if (!$courses): ?>
            <p class="no-records">No records found.</p>
          <?php endif; ?>

          <?php foreach ($courses as $course): ?>
            <article class="card">
              <img src="<?= h(courseImageUrl($course['image'])) ?>"
                alt="<?= h($course['image_alt'] ?: $course['title']) ?>">
              <div class="card-content">
                <h3><?= h($course['title']) ?></h3>
                <p><?= h($course['description'] ?? '') ?></p>
                <ul>
                  <li>Level: <?= h($course['level_name']) ?></li>
                  <li>Length: <?= h(formatDuration($course['duration_weeks'])) ?></li>
                  <li>Number of modules: <?= (int) $course['module_count'] ?></li>
                </ul>
                <a href="#tutorials">Open course</a>
                <div class="card-actions">
                  <a href="edit.php?id=<?= (int) $course['course_id'] ?>">Edit</a>
                  <a href="delete.php?id=<?= (int) $course['course_id'] ?>">Delete</a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
          <nav class="pagination" aria-label="Course pages">
            <?php
            // Keep the search and filter values in every page link.
            for ($i = 1; $i <= $totalPages; $i++) {
                $linkParams = ['page' => $i];
                if ($search !== '') {
                    $linkParams['q'] = $search;
                }
                if ($levelId !== false && $levelId > 0) {
                    $linkParams['level'] = $levelId;
                }
                $url = 'index.php?' . http_build_query($linkParams) . '#courses';
                $class = $i === $page ? ' class="current"' : '';
                echo '<a href="' . h($url) . '"' . $class . '>' . $i . '</a> ';
            }
            ?>
          </nav>
        <?php endif; ?>
      </section>

      <section id="course-glance">
        <h2 class="heading">Course at a glance</h2>
        <p class="sub">Quick overview of all available courses and their duration.</p>

        <div class="glance-box">
          <ul class="glance-list">
            <?php foreach ($glance as $g): ?>
              <li><?= h($g['title']) ?> (<?= h(formatDuration($g['duration_weeks'])) ?>)</li>
            <?php endforeach; ?>
          </ul>
          <p class="total-time">Total study time: <?= h(formatDuration($totalWeeks)) ?></p>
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
              <source src="How_WIFI_Actually_Works_.mp4" type="video/mp4">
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
        <form action="index.php#courses" method="get">
          <input type="text" name="q" placeholder="Search notes...">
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

<?php require __DIR__ . '/footer.php'; ?>
