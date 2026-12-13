<?php
require __DIR__ . '/connect.php';

$stmt = $pdo->prepare(
  'SELECT g.guide_id, g.title, g.description, g.downloads, g.guide_image,
          c.category_name, l.level_name
   FROM study_guide g
   INNER JOIN category c ON g.category_id = c.category_id
   INNER JOIN popularity_level l ON g.level_id = l.level_id
   ORDER BY g.guide_id DESC'
);
$stmt->execute();
$rows = $stmt->fetchAll();

$totalDownloads = array_sum(array_column($rows, 'downloads'));

$stmt = $pdo->prepare(
  'SELECT pod_id, title, description, audio_ogg, audio_mp3
   FROM pod
   ORDER BY pod_id'
);
$stmt->execute();
$pods = $stmt->fetchAll();

$pageTitle = 'PodzStudy';
require __DIR__ . '/header.php';
?>

<main>

  <section class="hero">
  <h1> Master Your Studies with PodzStudy </h1>
  <p>Free curated study guides, audio lectures summaries, and high-yield academic resources created for students.</p>
  <div class="hero-buttons">
    <button class="primary-button">Browse Resources</button>
    <button class="secondary-button">Listen to Pods</button>
  </div>
  <div class="hero-search">
        <input type="text" placeholder="Search textbooks, topics, formulas, or summaries">
        <button class="primary-button">
          Search
        </button>
  </div>
  <div class="hero-suggestion">
    <span>Quick Filters: </span>
    <span class="suggestions">Computer Science</span>
    <span class="suggestions">Biology</span>
    <span class="suggestions">Calculus</span>
    <span class="suggestions">Psychology</span>
  </div>
</section>

  <section class="demo">

    <h2>
      Watch PodzStudy in Action in 2 Minutes
    </h2>
    <p>Discover how thousands of university students use our curated lecture notes, audio pods, and automated academic tools for high-yield exam preparation.</p>


    <video width="400" controls>
  <source src="uploads/boy.mp4" type="video/mp4">
  <source src="mov_bbb.ogg" type="video/ogg">
  Your browser does not support HTML video.
</video>
  </section>



  <div class="content-layout">
      <aside>
    <ul class="links">
        <li><a href="#work">Study</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#teaching">Course</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
  </aside>

  <div>

  <section class="popular" id="work">
    <div>
      <p>Our trending courses</p>
      <h2>Recommended Study Guides</h2>
      <p>Curated lecture notes and chapter digests written by top students</p>
      <span>View all the guides</span>
      <a href="add.php" class="add-link">+ Add study guide</a>
      <span class="total-downloads"><?= number_format($totalDownloads / 1000, 1) ?>k total downloads</span>

      <div class="cards">
        <?php if (!$rows): ?>
          <p class="empty-message">No records found.</p>
        <?php endif; ?>

        <?php foreach ($rows as $row): ?>
          <div class="card">
            <?php if (!empty($row['guide_image'])): ?>
              <img src="uploads/<?= rawurlencode($row['guide_image']) ?>" alt="">
            <?php endif; ?>
            <h3><?= htmlspecialchars($row['title']) ?></h3>
            <p><?= htmlspecialchars($row['description'] ?? '') ?></p>
            <p class="card-meta"><?= htmlspecialchars($row['category_name']) ?> &middot; <?= htmlspecialchars($row['level_name']) ?></p>

            <div class="download-details">
              <span><?= number_format($row['downloads'] / 1000, 1) ?>k downloads</span>
              <button class="primary-button">Download PDF</button>
            </div>

            <div class="card-actions">
              <a href="edit.php?id=<?= (int) $row['guide_id'] ?>">Edit</a>
              <a href="delete.php?id=<?= (int) $row['guide_id'] ?>" class="delete-link">Delete</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>


  <section class="popular" id="teaching">
  <div>
    <p>Our trending Pods</p>
    <h2>Recommended Listen</h2>
    <p>Curated audio lessons and educational podcasts created for students</p>
    <span>View all the Pods</span>

    <div class="cards">
      <?php if (!$pods): ?>
        <p class="empty-message">No records found.</p>
      <?php endif; ?>

      <?php foreach ($pods as $p): ?>
        <div class="card">
          <h3><?= htmlspecialchars($p['title']) ?></h3>
          <p><?= htmlspecialchars($p['description'] ?? '') ?></p>

          <audio controls>
            <?php if (!empty($p['audio_ogg'])): ?>
              <source src="<?= htmlspecialchars($p['audio_ogg']) ?>" type="audio/ogg">
            <?php endif; ?>
            <?php if (!empty($p['audio_mp3'])): ?>
              <source src="<?= htmlspecialchars($p['audio_mp3']) ?>" type="audio/mpeg">
            <?php endif; ?>
            Your browser does not support the audio element.
          </audio>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

</div>
  </div>


<section class="advertisement" id="about">
<figure>
  <img src="uploads/podz.png" alt="Brandin 'Podz' Podzeimski" style="width:400px">
  <figcaption>Brandin 'Podz' Podzeimski</figcaption>
</figure>
    <div>
      <h2>
        Think like Podz. Outwork the odds.
      </h2>
    </div>
</section>

</main>

<?php require __DIR__ . '/footer.php'; ?>