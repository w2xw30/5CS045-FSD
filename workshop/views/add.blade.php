@extends('layout')

@section('title', 'Add Study Guide - PodzStudy')
@section('main_class', 'form-page')

@section('content')
  <h1>Add Study Guide</h1>
  @include('partials.guide-form', ['buttonText' => 'Add'])
@endsection
