@if ($errors)
  <ul class="errors">
    @foreach ($errors as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
@endif

<form method="post" enctype="multipart/form-data">
  <label for="title">Title</label>
  <input type="text" id="title" name="title" maxlength="120" value="{{ $title }}">

  <label for="description">Description</label>
  <textarea id="description" name="description" rows="4">{{ $description }}</textarea>

  <label for="downloads">Downloads</label>
  <input type="text" id="downloads" name="downloads" value="{{ $downloads }}">

  <label for="category_id">Category</label>
  <select id="category_id" name="category_id">
    <option value="">-- Choose a category --</option>
    @foreach ($categories as $c)
      <option value="{{ $c['category_id'] }}" @if ($categoryId == $c['category_id']) selected @endif>{{ $c['category_name'] }}</option>
    @endforeach
  </select>

  <label for="level_id">Popularity</label>
  <select id="level_id" name="level_id">
    <option value="">-- Choose a level --</option>
    @foreach ($levels as $l)
      <option value="{{ $l['level_id'] }}" @if ($levelId == $l['level_id']) selected @endif>{{ $l['level_name'] }}</option>
    @endforeach
  </select>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

  <div class="form-actions">
    <button type="submit" class="primary-button">{{ $buttonText }}</button>
    <a href="index.php">Cancel</a>
  </div>
</form>
