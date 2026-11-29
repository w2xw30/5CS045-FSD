<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PodzStudy</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <nav>
      <a href="#" class="logo">Podz<span>Study</span></a>
      <ul class="nav-links">
        <li><a href="#work">Study</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#teaching">Course</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
      <button class="primary-button">
        Get Started
      </button>

    </nav>
  </header>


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
  <source src="boy.mp4" type="video/mp4">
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
  <section class="popular">
  <div>
  <p>Our trending courses</p>
  <h2>Recommended Study Guides</h2>
  <p>Curated lecture notes and chapter digests written by top students</p>
  <span>View all the guides</span>

  <?php
  $courses = ["name"=>"Linear Algebra Master Notes","description"=>"","Comprehensive 48-page synthesis covering vector spaces, matrix eigenvalues, and singular value decomposition."=>"12.8k downloads"]

  ?>
  <div class="cards">
    <div class="card">
      <h3>Linear Algebra Master Notes</h3>
      <p>Comprehensive 48-page synthesis covering vector spaces, matrix eigenvalues, and singular value decomposition.</p>
      <div class="download-details">
        <span>12.8k downloads</span>
        <button class="primary-button">Download PDF</button>
      </div>
    </div>

    <div class="card">
      <h3>Linear Algebra Master Notes</h3>
      <p>Comprehensive 48-page synthesis covering vector spaces, matrix eigenvalues, and singular value decomposition.</p>
      <div class="download-details">
        <span>12.8k downloads</span>
        <button class="primary-button">Download PDF</button>
      </div>
    </div>

    <div class="card">
      <h3>Linear Algebra Master Notes</h3>
      <p>Comprehensive 48-page synthesis covering vector spaces, matrix eigenvalues, and singular value decomposition.</p>
      <div class="download-details">
        <span>12.8k downloads</span>
        <button class="primary-button">Download PDF</button>
      </div>
    </div>

    <div class="card">

      <h3>Linear Algebra Master Notes</h3>
      <p>Comprehensive 48-page synthesis covering vector spaces, matrix eigenvalues, and singular value decomposition.</p>
      <div class="download-details">
        <span>12.8k downloads</span>
        <button class="primary-button">Download PDF</button>
      </div>
    </div>

    <div class="card">
      <h3>Linear Algebra Master Notes</h3>
      <p>Comprehensive 48-page synthesis covering vector spaces, matrix eigenvalues, and singular value decomposition.</p>
      <div class="download-details">
        <span>12.8k downloads</span>
        <button class="primary-button">Download PDF</button>
      </div>
    </div>
  </div>
</section>

<section class="popular">
  <div>
  <p>Our trending Pods</p>
  <h2>Recommended Listen</h2>
  <p>Curated lecture notes and chapter digests written by top students</p>
  <span>View all the Pods</span>
  <div class="cards">
        
    <div class="card">

      <h3>Linear Algebra Master Podz</h3>
      <p>Comprehensive 48-page synthesis covering vector spaces, matrix eigenvalues, and singular value decomposition.</p>
      <audio controls>
  <source src="horse.ogg" type="audio/ogg">
  <source src="correct.mp3" type="audio/mpeg">
Your browser does not support the audio element.
</audio>
    </div>
    <div class="card">

      <h3>Linear Algebra Master Podz</h3>
      <p>Comprehensive 48-page synthesis covering vector spaces, matrix eigenvalues, and singular value decomposition.</p>
      <audio controls>
  <source src="horse.ogg" type="audio/ogg">
  <source src="correct.mp3" type="audio/mpeg">
Your browser does not support the audio element.
</audio>
    </div>

  </div>
</section>
</div>
  </div>


<section class="advertisement">
<figure>
  <img src="podz.png" alt="him" style="width:400px">
  <figcaption>Brandin 'Podz' Podzeimski</figcaption>
</figure>
    <div>
      <h2>
        Think like Podz. Outwork the odds.
      </h2>
    </div>
</section>

</main>


  <footer id="contact">
    <p>Copyright @ 2x</p>
    <p class="footer-mail"><a href="#">bishesh10subedi@gmail.com</a></p>
    <small>khai kei ta hola</small>
  </footer>

</body>
</html>
