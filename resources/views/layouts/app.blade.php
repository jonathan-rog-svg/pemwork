<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Helpdesk TI Kampus</title>
</head>
<body>
  <nav>
    <a href="{{ route('tickets.index') }}">Daftar tiket</a>
    @auth
      <span>| Masuk sebagai {{ auth()->user()->name }}</span>
      <form method="post" action="{{ route('logout') }}" style="display:inline">
        @csrf
        <button type="submit">Keluar</button>
      </form>
    @endauth
  </nav>

  @if(session('success'))
    <p>{{ session('success') }}</p>
  @endif

  @yield('content')
</body>
</html>