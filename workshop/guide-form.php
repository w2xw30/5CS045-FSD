<?php if ($errors): ?>
  <ul class="errors">
    <?php foreach ($errors as $error): ?>
      <li><?= htmlspecialchars($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
  <label for="title">Title</label>
  <input type="text" id="title" name="title" maxlength="120"
         value="<?= htmlspecialchars($title) ?>">

  <label for="description">Description</label>
  <textarea id="description" name="description" rows="4"><?= htmlspecialchars($description) ?></textarea>

  <label for="downloads">Downloads</label>
  <input type="text" id="downloads" name="downloads"
         value="<?= htmlspecialchars((string) $downloads) ?>">

  <label for="category_id">Category</label>
  <select id="category_id" name="category_id">
    <option value="">-- Choose a category --</option>
    <?php foreach ($categories as $c): ?>
      <option value="<?= (int) $c['category_id'] ?>"
        <?= (string) $categoryId === (string) $c['category_id'] ? 'selected' : '' ?>>
        <?= htmlspecialchars($c['category_name']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="level_id">Popularity</label>
  <select id="level_id" name="level_id">
    <option value="">-- Choose a level --</option>
    <?php foreach ($levels as $l): ?>
      <option value="<?= (int) $l['level_id'] ?>"
        <?= (string) $levelId === (string) $l['level_id'] ? 'selected' : '' ?>>
        <?= htmlspecialchars($l['level_name']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

  <div class="form-actions">
    <button type="submit" class="primary-button"><?= htmlspecialchars($buttonText) ?></button>
    <a href="index.php">Cancel</a>
  </div>
</form>