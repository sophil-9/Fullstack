<?php
// Shared form for add.php and edit.php.
// Needs: $form, $levels, $errors, $buttonText. Optional: $currentImage.
?>
<?php if ($errors): ?>
  <ul class="errors">
    <?php foreach ($errors as $error): ?>
      <li><?= h($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="course-form">

  <label for="title">Title</label>
  <input type="text" id="title" name="title" maxlength="100" value="<?= h($form['title']) ?>">

  <label for="description">Description</label>
  <textarea id="description" name="description" rows="3" maxlength="255"><?= h($form['description']) ?></textarea>

  <label for="level_id">Level</label>
  <select id="level_id" name="level_id">
    <option value="">-- Choose a level --</option>
    <?php foreach ($levels as $l): ?>
      <option value="<?= (int) $l['level_id'] ?>" <?= (string) $l['level_id'] === (string) $form['level_id'] ? 'selected' : '' ?>>
        <?= h($l['level_name']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <div class="form-row">
    <div>
      <label for="module_count">Number of modules</label>
      <input type="number" id="module_count" name="module_count" min="1" max="100" value="<?= h($form['module_count']) ?>">
    </div>
    <div>
      <label for="duration_weeks">Length (weeks)</label>
      <input type="number" id="duration_weeks" name="duration_weeks" min="1" max="100" value="<?= h($form['duration_weeks']) ?>">
    </div>
  </div>

  <label for="image_alt">Image description (alt text)</label>
  <input type="text" id="image_alt" name="image_alt" maxlength="150" value="<?= h($form['image_alt']) ?>">

  <?php if (!empty($currentImage)): ?>
    <p class="current-image">Current image:</p>
    <img class="preview" src="<?= h(courseImageUrl($currentImage)) ?>" alt="Current course image">
  <?php endif; ?>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

  <button type="submit" class="button"><?= h($buttonText) ?></button>
  <a href="index.php">Cancel</a>
</form>
