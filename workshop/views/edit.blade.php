@extends('layout')

@section('title', 'Edit Study Guide - PodzStudy')
@section('main_class', 'form-page')

@section('content')
  <h1>Edit Study Guide</h1>
  @include('partials.guide-form', ['buttonText' => 'Save changes'])
@endsection
