<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'PodzStudy')</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

@include('partials.header')

<main class="@yield('main_class')">
@yield('content')
</main>

@include('partials.footer')

</body>
</html>
