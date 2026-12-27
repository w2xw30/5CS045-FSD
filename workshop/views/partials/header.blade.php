<header class="site-header">
  <nav>
    <a href="index.php" class="logo">Podz<span>Study</span></a>
    <ul class="nav-links">
      <li><a href="index.php#work">Study</a></li>
      <li><a href="index.php#about">About</a></li>
      <li><a href="index.php#teaching">Course</a></li>
    </ul>
    @if ($username)
      <button class="primary-button" onclick="window.location.href='logout.php'">Logout</button>
    @else
      <button class="primary-button" onclick="window.location.href='register.php'">Get Started</button>
    @endif
  </nav>
</header>
