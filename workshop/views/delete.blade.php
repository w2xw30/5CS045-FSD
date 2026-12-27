@extends('layout')

@section('title', 'Delete Study Guide - PodzStudy')
@section('main_class', 'form-page')

@section('content')
  <h1>Delete Study Guide</h1>

  @if ($error)
    <p class="error">{{ $error }}</p>
  @endif

  <p>Are you sure you want to delete <strong>{{ $record['title'] }}</strong>?</p>

  <form method="post">
    <div class="form-actions">
      <button type="submit" class="primary-button">Yes, delete</button>
      <a href="index.php">Cancel</a>
    </div>
  </form>
@endsection
