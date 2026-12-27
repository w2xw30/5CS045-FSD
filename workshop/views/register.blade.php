@extends('layout')

@section('title', 'Register - PodzStudy')
@section('main_class', 'form-page auth-page')

@section('content')
  <h1>Register</h1>

  @if ($error)
    <p class="error">{{ $error }}</p>
  @endif

  <form method="post">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" placeholder="Username" autocomplete="username">

    <label for="password">Password</label>
    <input type="password" id="password" name="password" placeholder="Password" autocomplete="new-password">

    <div class="form-actions">
      <button type="submit" class="primary-button">Register</button>
    </div>

    <p class="auth-switch">
      <span>Already have an account?</span>
      <a href="login.php">Sign In</a>
    </p>
  </form>
@endsection
