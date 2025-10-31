<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pricing Settings</title>
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <style>
    body { background:#f5f7fb; }
    .layout { display:flex; min-height:100vh; }
    .sidebar { width:260px; background:#111827; color:#fff; padding:1.25rem; }
    .sidebar .brand { font-weight:700; margin-bottom:1.25rem; }
    .sidebar a { color:#e5e7eb; text-decoration:none; display:block; padding:.5rem .75rem; border-radius:.5rem; margin:.25rem 0; }
    .sidebar a.active, .sidebar a:hover { background:#1f2937; color:#fff; }
    .content { flex:1; padding:2rem; }
    .card { border:none; border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,.06); }
    .btn-primary { background:#bc254e; border-color:#bc254e; }
    .btn-primary:hover { background:#a61f43; border-color:#a61f43; }
    .sent-message { background:#16a34a; color:#fff; padding:12px 16px; border-radius:8px; margin-bottom:20px; }
    .error-message { background:#dc2626; color:#fff; padding:12px 16px; border-radius:8px; }
    .help-text { font-size:0.875rem; color:#6b7280; margin-top:0.25rem; }
  </style>
</head>
<body>
  <div class="layout">
    <aside class="sidebar">
      <div class="brand">Admin Panel</div>
      <nav>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('dashboard.all-forms') }}">All Forms</a>
        <a href="{{ route('dashboard.topbar') }}">Top Bar</a>
        <a href="{{ route('dashboard.hero') }}">Hero Section</a>
        <a href="{{ route('dashboard.about-us') }}">About Us</a>
        <a href="{{ route('dashboard.pricing') }}" class="active">Pricing</a>
        <a href="{{ route('dashboard.contact') }}">Contact</a>
        <a href="#" onclick="document.getElementById('logoutForm').submit(); return false;">Logout</a>
        <form id="logoutForm" method="post" action="{{ route('logout') }}">@csrf</form>
      </nav>
    </aside>
    <main class="content">
      <div class="container-fluid">
        <h3 class="mb-4">Pricing Settings</h3>
        
        @if (session('success'))
          <div class="sent-message">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
          <div class="error-message mb-3">
            <ul class="mb-0 ps-3">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="card">
          <div class="card-body">
            <form action="{{ route('dashboard.pricing.update') }}" method="post">
              @csrf
              
              <div class="mb-3">
                <label class="form-label">First Consultation Fee</label>
                <input type="text" name="consultation_fee" class="form-control" value="{{ old('consultation_fee', $pricing->consultation_fee ?? '$299') }}" required>
                <div class="help-text">Enter the fee with dollar sign, e.g., $299</div>
              </div>

              <div class="mb-3">
                <label class="form-label">Follow Up Monthly Visits Fee</label>
                <input type="text" name="monthly_visit_fee" class="form-control" value="{{ old('monthly_visit_fee', $pricing->monthly_visit_fee ?? '$175') }}" required>
                <div class="help-text">Enter the fee with dollar sign, e.g., $175</div>
              </div>

              <div class="mb-3">
                <label class="form-label">Restart Treatment Fee</label>
                <input type="text" name="restart_fee" class="form-control" value="{{ old('restart_fee', $pricing->restart_fee ?? '$299') }}" required>
                <div class="help-text">Enter the fee with dollar sign, e.g., $299</div>
              </div>

              <button type="submit" class="btn btn-primary">Update Settings</button>
            </form>
          </div>
        </div>
      </div>
    </main>
  </div>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var successEl = document.querySelector('.sent-message');
      if (successEl) setTimeout(() => successEl.remove(), 5000);
    });
  </script>
</body>
</html>

