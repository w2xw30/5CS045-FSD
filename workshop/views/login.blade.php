@extends('layout')

@section('title', 'Login - PodzStudy')
@section('main_class', 'form-page auth-page')

@section('content')
  <h1>Login</h1>

  @if ($error)
    <p class="error">{{ $error }}</p>
  @endif

  <form method="post">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" placeholder="Username" autocomplete="username">

    <label for="password">Password</label>
    <input type="password" id="password" name="password" placeholder="Password" autocomplete="current-password">

    <div class="form-actions">
      <button type="submit" class="primary-button">Login</button>
    </div>

    <p class="auth-switch">
      <span>Don't have an account?</span>
      <a href="register.php">Register</a>
    </p>
  </form>
@endsection
