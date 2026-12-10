@extends('layouts.app')

@section('content')
  <h1>Masuk Helpdesk</h1>

  <form method="post" action="{{ route('login.store') }}">
    @csrf
    <label>
      Email
      <input type="email" name="email" value="{{ old('email') }}" required>
    </label>
    @error('email')
      <p class="error">{{ $message }}</p>
    @enderror

    <label>
      Password
      <input type="password" name="password" required autocomplete="current-password">
    </label>
    @error('password')
      <p class="error">{{ $message }}</p>
    @enderror

    <button type="submit">Masuk</button>
  </form>
@endsection