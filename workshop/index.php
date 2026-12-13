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
  <source src="media/boy.mp4" type="video/mp4">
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
  
<div>
  <section class="popular">
    <div>
      <p>Our trending courses</p>
      <h2>Recommended Study Guides</h2>
      <p>Curated lecture notes and chapter digests written by top students</p>
      <span>View all the guides</span>

      <?php
        require_once "functions.php";

        $courses = [
          [
            "name" => "Linear Algebra Master Notes",
            "description" => "Comprehensive 48-page synthesis covering vector spaces, matrix eigenvalues, and singular value decomposition.",
            "downloads" => 12.8,
            "popularity" => "Famous",
          ],
          [
            "name" => "Calculus & Optimization",
            "description" => "Complete guide to derivatives, partial differentiation, gradient descent, and optimization techniques.",
            "downloads" => 9.4,
            "popularity" => "Famous",
          ],
          [
            "name" => "Probability & Statistics",
            "description" => "Essential concepts covering probability distributions, hypothesis testing, p-values, confidence intervals, and statistical inference.",
            "downloads" => 8.7,
            "popularity" => "Famous",
          ],
          [
            "name" => "Machine Learning Fundamentals",
            "description" => "Detailed notes on supervised learning, regression, classification, model evaluation, and feature engineering.",
            "downloads" => 15.2,
            "popularity" => "Famous",
          ],
          [
            "name" => "Deep Learning Essentials",
            "description" => "Comprehensive guide to neural networks, backpropagation, activation functions, CNNs, and deep learning architectures.",
            "downloads" => 11.6,
            "popularity" => "Semi-Famous",
          ]
        ];

        $famous_courses = getCoursesByPopularity($courses,'Famous');

        $total_time = getTotalWeeks($famous_courses);

        echo "<span style='color:black; float:right;''>{$total_time}k total downloads</span>";

        echo "<div class='cards'>";

        foreach ($famous_courses as $c) {
          echo "
            <div class='card'>
              <h3>{$c['name']}</h3>
              <p>{$c['description']}</p>

              <div class='download-details'>
                <span>" . formatDownloads($c['downloads']) . "</span>
                <button class='primary-button'>Download PDF</button>
              </div>
            </div>
          ";
        }

        echo "</div>";
      ?>
    </div>
  </section>


  <section class="popular">
  <div>
    <p>Our trending Pods</p>
    <h2>Recommended Listen</h2>
    <p>Curated audio lessons and educational podcasts created for students</p>
    <span>View all the Pods</span>

    <?php
      require_once "functions.php";
      $pods = [
        [
          "name" => "Linear Algebra Master Podz",
          "description" => "Comprehensive guide covering vector spaces, matrix eigenvalues, and singular value decomposition.",
          "audio" => "horse.ogg",
          "audio_mp3" => "media/correct.mp3"
        ],
        [
          "name" => "Calculus & Optimization Podz",
          "description" => "Learn derivatives, partial differentiation, gradient descent, and optimization techniques.",
          "audio" => "calculus.ogg",
          "audio_mp3" => "media/correct.mp3"
        ]
      ];



      $formattedPods = formattedName($pods);

      echo "<div class='cards'>";

      foreach ($formattedPods as $p) {
        echo "
          <div class='card'>
            <h3>{$p['display_name']}</h3>
            <p>{$p['description']}</p>

            <audio controls>
              <source src='{$p['audio']}' type='audio/ogg'>
              <source src='{$p['audio_mp3']}' type='audio/mpeg'>
              Your browser does not support the audio element.
            </audio>
          </div>
        ";
      }

      echo "</div>";
    ?>
  </div>
</section>
</div>

</div>
  </div>


<section class="advertisement">
<figure>
  <img src="media/podz.png" alt="him" style="width:400px">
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
