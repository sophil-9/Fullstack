@extends('layout')

@section('title', 'Delete course | sophil Learns')

@section('content')
  <div class="container single">
    <main>
      <h2 class="heading">Delete course</h2>

      @if ($error)
        <p class="errors">{{ $error }}</p>
      @endif

      <p>Are you sure you want to delete <strong>{{ $course['title'] }}</strong>?</p>

      <form method="post" class="delete-form">
        <button type="submit" class="button danger">Yes, delete</button>
        <a href="index.php">Cancel</a>
      </form>
    </main>
  </div>
@endsection
