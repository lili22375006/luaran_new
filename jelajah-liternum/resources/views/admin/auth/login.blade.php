<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Admin — Jelajah LiterNum</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
</head>
<body>
  <div class="admin-login-wrap">
    <div class="admin-login-card">
      <div class="admin-login-accent"></div>

      <div class="admin-login-head">
        <img src="{{ asset('images/logo-umk.png') }}" alt="Logo UMK" />
        <h1>Panel Admin</h1>
        <p>Jelajah LiterNum · Pengelolaan Data &amp; Laporan</p>
      </div>

      @if(session('toast'))
        <div class="alert {{ session('toast.type') === 'error' ? 'alert-error' : '' }}" style="background:var(--surface-alt);border-color:var(--border-strong);color:#fff">
          {{ session('toast.message') }}
        </div>
      @endif

      <form action="{{ route('admin.login.submit') }}" method="POST" novalidate>
        @csrf
        <div class="form-group">
          <label for="email">Email Admin</label>
          <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            class="form-control"
            placeholder="admin@liternum.id"
            autocomplete="username"
            required
          />
          @error('email')
            <span class="field-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="password">Kata Sandi</label>
          <input
            type="password"
            id="password"
            name="password"
            class="form-control"
            placeholder="••••••••"
            autocomplete="current-password"
            required
          />
          @error('password')
            <span class="field-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group" style="display:flex;align-items:center;gap:8px;">
          <input type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} />
          <label for="remember" style="margin:0;font-weight:500;font-size:0.84rem;color:var(--text-muted)">Ingat sesi saya</label>
        </div>

        <button type="submit" class="btn btn-primary btn-block" style="padding:12px;">Masuk ke Panel Admin</button>
      </form>

      <div style="text-align:center;margin-top:18px;">
        <a href="{{ route('login') }}" style="font-size:0.84rem;color:var(--blue-bright);text-decoration:none;font-weight:600;">
          &larr; Kembali ke Login Guru
        </a>
      </div>
    </div>
  </div>
</body>
</html>
