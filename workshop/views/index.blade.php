@extends('layout')

@section('title', 'PodzStudy')

@section('content')

  <section class="hero">
    <h1> Master Your Studies with PodzStudy </h1>
    <p>Free curated study guides, audio lectures summaries, and high-yield academic resources created for students.</p>
    <div class="hero-buttons">
      <button class="primary-button">Browse Resources</button>
      <button class="secondary-button">Listen to Pods</button>
    </div>
    <form method="get" action="index.php" class="hero-search">
      <input type="search" name="q" placeholder="Search textbooks, topics, formulas, or summaries"
             value="{{ $search }}">
      <select name="filter">
        <option value="">All</option>
        @foreach ($categories as $c)
          <option value="{{ $c['category_id'] }}" @if ($filter == $c['category_id']) selected @endif>{{ $c['category_name'] }}</option>
        @endforeach
      </select>
      <button type="submit" class="primary-button">Search</button>
      <a href="index.php" class="reset-link">Reset</a>
    </form>
    <div class="hero-suggestion">
      <span>Quick Filters: </span>
      <span class="suggestions">Computer Science</span>
      <span class="suggestions">Biology</span>
      <span class="suggestions">Calculus</span>
      <span class="suggestions">Psychology</span>
    </div>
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
          <span class="total-downloads">{{ number_format($totalDownloads / 1000, 1) }}k total downloads</span>

          <div class="cards">
            @if (!$rows)
              <p class="empty-message">No records found.</p>
            @endif

            @foreach ($rows as $row)
              <div class="card">
                @if (!empty($row['guide_image']))
                  <img src="uploads/{{ rawurlencode($row['guide_image']) }}" alt="">
                @endif
                <h3>{{ $row['title'] }}</h3>
                <p>{{ $row['description'] ?? '' }}</p>
                <p class="card-meta">{{ $row['category_name'] }} &middot; {{ $row['level_name'] }}</p>

                <div class="download-details">
                  <span>{{ number_format($row['downloads'] / 1000, 1) }}k downloads</span>
                  <button class="primary-button">Download PDF</button>
                </div>

                <div class="card-actions">
                  <a href="edit.php?id={{ $row['guide_id'] }}">Edit</a>
                  <a href="delete.php?id={{ $row['guide_id'] }}" class="delete-link">Delete</a>
                </div>
              </div>
            @endforeach
          </div>

          <div class="pagination">
            @for ($i = 1; $i <= $totalPages; $i++)
              <a href="index.php?{{ http_build_query(['q' => $search, 'filter' => $filter, 'page' => $i]) }}"
                 class="{{ $i === $page ? 'active-page' : '' }}">{{ $i }}</a>
            @endfor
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
            @if (!$pods)
              <p class="empty-message">No records found.</p>
            @endif

            @foreach ($pods as $p)
              <div class="card">
                <h3>{{ $p['title'] }}</h3>
                <p>{{ $p['description'] ?? '' }}</p>

                <audio controls>
                  @if (!empty($p['audio_ogg']))
                    <source src="{{ $p['audio_ogg'] }}" type="audio/ogg">
                  @endif
                  @if (!empty($p['audio_mp3']))
                    <source src="{{ $p['audio_mp3'] }}" type="audio/mpeg">
                  @endif
                  Your browser does not support the audio element.
                </audio>
              </div>
            @endforeach
          </div>
        </div>
      </section>
    </div>
  </div>

    <section class="advertisement" id="about">
    <div>
      <h2>
        Think like Podz. Outwork the odds.
      </h2>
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



@endsection
