@extends('layouts.app')

@section('content')
<div class="usm-login-wrapper">
  <div class="usm-login-card">
    <div class="usm-login-header">
      <span class="usm-login-badge">PORTAL LAYANAN TI</span>
      <h1>Masuk ke Helpdesk</h1>
      <p>Silakan masuk menggunakan akun mahasiswa atau staf USM</p>
    </div>

    @if ($errors->any())
      <div class="usm-login-error">
        @foreach ($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach
      </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf

      <div class="usm-form-group">
        <label for="email">Alamat Email</label>
        <input
          id="email"
          type="email"
          name="email"
          value="{{ old('email') }}"
          required
          autofocus
          autocomplete="email"
          placeholder="contoh: alya@example.test"
        >
      </div>

      <div class="usm-form-group">
        <label for="password">Kata Sandi</label>
        <div class="password-wrapper">
          <input
            id="password"
            type="password"
            name="password"
            required
            autocomplete="current-password"
            placeholder="Masukkan kata sandi"
          >
          <button
            type="button"
            class="toggle-password"
            onclick="togglePasswordVisibility()"
            aria-label="Tampilkan atau sembunyikan kata sandi"
            title="Tampilkan / Sembunyikan Kata Sandi"
          >
            <!-- Ikon Mata Terbuka -->
            <svg id="eye-open" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
              <circle cx="12" cy="12" r="3"></circle>
            </svg>

            <!-- Ikon Mata Dicoret -->
            <svg id="eye-closed" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
              <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
              <line x1="1" y1="1" x2="23" y2="23"></line>
            </svg>
          </button>
        </div>
      </div>

      <button type="submit" class="usm-btn-submit">
        Masuk
      </button>
    </form>

    <div class="usm-demo-box">
      <strong>Akun Demo Praktikum:</strong>
      <div>&bull; Mahasiswa A: <code>alya@example.test</code> / <code>password</code></div>
      <div>&bull; Mahasiswa B: <code>bima@example.test</code> / <code>password</code></div>
    </div>
  </div>
</div>

<style>
  .usm-login-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 16px 0 24px;
  }

  .usm-login-card {
    width: 100%;
    max-width: 420px;
    background: #FFFFFF;
    border: 1px solid #D8E2F0;
    border-top: 4px solid #0B3C78;
    border-radius: 12px;
    padding: 28px 30px;
    box-shadow: 0 6px 20px rgba(11, 60, 120, 0.08);
  }

  .usm-login-header {
    text-align: center;
    margin-bottom: 22px;
  }

  .usm-login-badge {
    display: inline-block;
    background-color: #EAF2FB;
    color: #0B3C78;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.5px;
    padding: 4px 10px;
    border-radius: 999px;
    margin-bottom: 8px;
  }

  .usm-login-header h1 {
    border: none;
    padding: 0;
    margin: 4px 0 6px;
    font-size: 22px;
    color: #072954;
  }

  .usm-login-header p {
    margin: 0;
    font-size: 13.5px;
    color: #64748B;
  }

  .usm-login-error {
    background-color: #FEF2F2;
    color: #991B1B;
    border-left: 4px solid #EF4444;
    padding: 10px 14px;
    border-radius: 8px;
    font-size: 13.5px;
    margin-bottom: 16px;
  }

  .usm-form-group {
    margin-bottom: 16px;
  }

  .usm-login-card input[type="email"],
  .usm-login-card input[type="password"],
  .usm-login-card input[type="text"] {
    width: 100%;
    max-width: 100%;
  }

  .password-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    width: 100%;
  }

  .password-wrapper input {
    padding-right: 42px;
  }

  .toggle-password {
    position: absolute;
    right: 8px;
    background: transparent !important;
    border: none !important;
    color: #64748B !important;
    padding: 5px 6px !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    border-radius: 6px;
  }

  .toggle-password:hover {
    color: #0B3C78 !important;
    background-color: #EAF2FB !important;
  }

  .usm-btn-submit {
    width: 100%;
    padding: 11px 16px;
    font-size: 14.5px;
    margin-top: 4px;
  }

  .usm-demo-box {
    margin-top: 20px;
    padding: 12px 14px;
    background-color: #EAF2FB;
    border-radius: 8px;
    font-size: 12.5px;
    color: #072954;
    line-height: 1.6;
  }

  .usm-demo-box code {
    background: #FFFFFF;
    padding: 1px 5px;
    border-radius: 4px;
    border: 1px solid #CBD5E1;
    font-size: 12px;
  }
</style>

<script>
  function togglePasswordVisibility() {
    const input = document.getElementById('password');
    const eyeOpen = document.getElementById('eye-open');
    const eyeClosed = document.getElementById('eye-closed');

    if (input.type === 'password') {
      input.type = 'text';
      eyeOpen.style.display = 'none';
      eyeClosed.style.display = 'block';
    } else {
      input.type = 'password';
      eyeOpen.style.display = 'block';
      eyeClosed.style.display = 'none';
    }
  }
</script>
@endsection