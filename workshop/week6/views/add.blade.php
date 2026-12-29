@extends('layout')

@section('title', 'Add course | sophil Learns')

@section('content')
  <div class="container single">
    <main>
      <h2 class="heading">Add a course</h2>
      <p class="sub">Fill in the details below. Only the title, level, modules and length are required.</p>
      @include('partials.course-form')
    </main>
  </div>
@endsection
