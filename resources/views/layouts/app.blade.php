<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Helpdesk TI Kampus — USM</title>
  <style>
    :root {
      --usm-blue: #0B3C78;
      --usm-blue-dark: #072954;
      --usm-blue-hover: #1456A8;
      --usm-blue-soft: #EAF2FB;
      --usm-gold: #F5B800;
      --bg-page: #F4F7FB;
      --bg-card: #FFFFFF;
      --border-color: #D8E2F0;
      --text-main: #1E293B;
      --text-muted: #64748B;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: 'Segoe UI', system-ui, -apple-system, Roboto, sans-serif;
      background-color: var(--bg-page);
      color: var(--text-main);
      line-height: 1.6;
    }

    /* Header & Navigasi Biru USM */
    nav {
      background: linear-gradient(135deg, var(--usm-blue-dark) 0%, var(--usm-blue) 100%);
      color: #FFFFFF;
      padding: 14px 28px;
      border-bottom: 3px solid var(--usm-gold);
      box-shadow: 0 2px 10px rgba(11, 60, 120, 0.16);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 14px;
    }

    nav::before {
      content: "USM | Helpdesk TI Kampus";
      font-weight: 700;
      font-size: 16px;
      letter-spacing: 0.3px;
      background: rgba(255, 255, 255, 0.12);
      padding: 6px 12px;
      border-radius: 8px;
      margin-right: 6px;
    }

    nav a {
      color: #FFFFFF;
      text-decoration: none;
      font-weight: 600;
      font-size: 14px;
      padding: 7px 14px;
      border-radius: 7px;
      background-color: rgba(255, 255, 255, 0.14);
      transition: background-color 0.18s ease;
    }

    nav a:hover {
      background-color: rgba(255, 255, 255, 0.26);
    }

    nav span {
      font-size: 13.5px;
      color: #E2E8F0;
      margin-left: auto;
    }

    nav form button {
      background-color: rgba(255, 255, 255, 0.14);
      border: 1px solid rgba(255, 255, 255, 0.35);
      color: #FFFFFF;
      padding: 6px 13px;
      font-size: 13px;
    }

    nav form button:hover {
      background-color: #DC2626;
      border-color: #DC2626;
    }

    /* Wadah Utama Konten */
    .usm-container {
      max-width: 1080px;
      margin: 26px auto;
      padding: 24px 28px;
      background: var(--bg-card);
      border: 1px solid var(--border-color);
      border-radius: 12px;
      box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
    }

    /* Pesan Sukses / Flash */
    .usm-alert-success {
      background-color: #ECFDF5;
      color: #065F46;
      border-left: 4px solid #10B981;
      padding: 12px 16px;
      border-radius: 8px;
      margin: 0 0 18px 0;
      font-weight: 500;
      font-size: 14px;
    }

    /* Tipografi & Judul */
    h1, h2, h3 {
      color: var(--usm-blue-dark);
      margin-top: 0;
    }

    h1 {
      font-size: 22px;
      border-bottom: 2px solid var(--usm-blue-soft);
      padding-bottom: 10px;
      margin-bottom: 18px;
    }

    h2 { font-size: 18px; }

    /* Tautan di dalam konten */
    .usm-container a {
      color: var(--usm-blue);
      font-weight: 600;
      text-decoration: none;
    }

    .usm-container a:hover {
      color: var(--usm-blue-hover);
      text-decoration: underline;
    }

    /* Tabel Tiket yang Rapi */
    table {
      width: 100%;
      border-collapse: collapse;
      margin: 16px 0;
      border: 1px solid var(--border-color);
      border-radius: 10px;
      overflow: hidden;
    }

    th {
      background-color: var(--usm-blue);
      color: #FFFFFF;
      text-align: left;
      padding: 11px 14px;
      font-size: 13.5px;
      font-weight: 600;
    }

    td {
      padding: 11px 14px;
      border-bottom: 1px solid var(--border-color);
      font-size: 14px;
    }

    tr:nth-child(even) td {
      background-color: #FAFBFD;
    }

    tr:hover td {
      background-color: var(--usm-blue-soft);
    }

    /* Form, Input, Select, Textarea */
    form > div, p {
      margin-bottom: 14px;
    }

    label {
      display: block;
      font-size: 13.5px;
      font-weight: 600;
      color: var(--usm-blue-dark);
      margin-bottom: 5px;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"],
    input[type="search"],
    select,
    textarea {
      width: 100%;
      max-width: 560px;
      padding: 9px 12px;
      border: 1px solid #CBD5E1;
      border-radius: 8px;
      font-size: 14px;
      font-family: inherit;
      color: var(--text-main);
      background-color: #FFFFFF;
      transition: border-color 0.15s, box-shadow 0.15s;
    }

    input:focus, select:focus, textarea:focus {
      outline: none;
      border-color: var(--usm-blue-hover);
      box-shadow: 0 0 0 3px rgba(20, 86, 168, 0.15);
    }

    /* Tombol Biru USM */
    button, input[type="submit"] {
      background-color: var(--usm-blue);
      color: #FFFFFF;
      border: none;
      border-radius: 8px;
      padding: 8px 16px;
      font-size: 13.5px;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.18s ease;
    }

    button:hover, input[type="submit"]:hover {
      background-color: var(--usm-blue-hover);
    }

    /* List di halaman detail / MVP / MVVM */
    ul {
      padding-left: 20px;
    }

    li {
      margin-bottom: 6px;
    }

    /* Footer Ringan */
    footer {
      text-align: center;
      color: var(--text-muted);
      font-size: 12.5px;
      padding: 12px 16px 28px;
    }
  </style>
</head>
<body>
  <nav>
    <a href="{{ route('tickets.index') }}">Daftar tiket</a>
    <a href="{{ url('/mvp') }}">Panel MVP</a>
    <a href="{{ url('/mvvm') }}">Panel MVVM</a>
    @auth
      <span>Masuk sebagai {{ auth()->user()->name }}</span>
      <form method="post" action="{{ route('logout') }}" style="display:inline">
        @csrf
        <button type="submit">Keluar</button>
      </form>
    @endauth
  </nav>

  <main class="usm-container">
    @if(session('success'))
      <p class="usm-alert-success">{{ session('success') }}</p>
    @endif

    @yield('content')
  </main>

  <footer>
    Helpdesk TI Kampus &bull; Universitas Semarang
  </footer>
</body>
</html>