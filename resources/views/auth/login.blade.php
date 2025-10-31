<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body { background:#f8fafc; }
        .login-card { max-width: 420px; margin: 8vh auto; background:#fff; border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,.08); }
        .login-card .card-body { padding: 2rem; }
        .brand { text-align:center; margin-bottom: 1rem; font-weight:700; color:#111827; }
        .btn-primary { background:#bc254e; border-color:#bc254e; }
        .btn-primary:hover { background:#a61f43; border-color:#a61f43; }
        .form-text-error { color:#dc2626; font-size:.875rem; margin-top:.25rem; }
    </style>
  </head>
  <body>
    <div class="login-card">
      <div class="card-body">
        <div class="brand">Suboxone Doctor Florida - Admin</div>
        <form method="post" action="{{ route('login.post') }}">
          @csrf
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            @error('email')<div class="form-text-error">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
            @error('password')<div class="form-text-error">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="remember" name="remember">
            <label class="form-check-label" for="remember">Remember me</label>
          </div>
          <div class="d-grid">
            <button class="btn btn-primary" type="submit">Login</button>
          </div>
        </form>
      </div>
    </div>
  </body>
  </html>

