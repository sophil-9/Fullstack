@extends('layout')

@section('title', 'Register | sophil Learns')

@section('content')
  <div class="container single">
    <main>
      <h2 class="heading">Register</h2>

      @if ($error)
        <p class="errors">{{ $error }}</p>
      @endif

      <form method="post" class="course-form">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Username" value="{{ $typed }}">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Password">

        <button type="submit" class="button">Register</button>
      </form>
      <p class="sub">Already have an account? <a href="login.php">Login</a></p>
    </main>
  </div>
@endsection
