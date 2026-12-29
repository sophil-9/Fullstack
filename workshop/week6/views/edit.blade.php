@extends('layout')

@section('title', 'Edit course | sophil Learns')

@section('content')
  <div class="container single">
    <main>
      <h2 class="heading">Edit course</h2>
      <p class="sub">Leave the image field empty to keep the current image.</p>
      @include('partials.course-form')
    </main>
  </div>
@endsection
