            <article class="card">
              <img src="{{ courseImageUrl($course['image']) }}"
                alt="{{ $course['image_alt'] ?: $course['title'] }}">
              <div class="card-content">
                <h3>{{ $course['title'] }}</h3>
                <p>{{ $course['description'] ?? '' }}</p>
                <ul>
                  <li>Level: {{ $course['level_name'] }}</li>
                  <li>Length: {{ formatDuration($course['duration_weeks']) }}</li>
                  <li>Number of modules: {{ (int) $course['module_count'] }}</li>
                </ul>
                <a href="#tutorials">Open course</a>
                <div class="card-actions">
                  <a href="edit.php?id={{ (int) $course['course_id'] }}">Edit</a>
                  <a href="delete.php?id={{ (int) $course['course_id'] }}">Delete</a>
                </div>
              </div>
            </article>
