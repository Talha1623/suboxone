<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us Settings</title>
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
    .form-section { margin-bottom:2rem; padding:1.5rem; background:#fff; border-radius:8px; border-left:4px solid #146ef5; }
    .form-section.card2 { border-left-color:#bc254e; }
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
        <a href="{{ route('dashboard.about-us') }}" class="active">About Us</a>
        <a href="{{ route('dashboard.pricing') }}">Pricing</a>
        <a href="{{ route('dashboard.contact') }}">Contact</a>
        <a href="#" onclick="document.getElementById('logoutForm').submit(); return false;">Logout</a>
        <form id="logoutForm" method="post" action="{{ route('logout') }}">@csrf</form>
      </nav>
    </aside>
    <main class="content">
      <div class="container-fluid">
        <h3 class="mb-4">About Us Section Settings</h3>
        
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
            <form action="{{ route('dashboard.about-us.update') }}" method="post">
              @csrf
              
              <div class="form-section">
                <h5 class="mb-3" style="color:#146ef5;">Card 1 (Blue Background)</h5>
                <div class="mb-3">
                  <label class="form-label">Title</label>
                  <input type="text" name="card1_title" class="form-control" value="{{ old('card1_title', $aboutUs->card1_title ?? 'Benefits of Suboxone') }}" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Content</label>
                  <textarea name="card1_content" class="form-control" rows="4" required>{{ old('card1_content', $aboutUs->card1_content ?? 'Suboxone helps reduce cravings, controls withdrawal symptoms, and supports long-term recovery. It allows patients to focus on rebuilding their lives with a lower risk of misuse.') }}</textarea>
                </div>
              </div>

              <div class="form-section card2">
                <h5 class="mb-3" style="color:#bc254e;">Card 2 (Red Background)</h5>
                <div class="mb-3">
                  <label class="form-label">Title</label>
                  <input type="text" name="card2_title" class="form-control" value="{{ old('card2_title', $aboutUs->card2_title ?? 'Effects of Suboxone') }}" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Content</label>
                  <textarea name="card2_content" class="form-control" rows="4" required>{{ old('card2_content', $aboutUs->card2_content ?? 'Suboxone works by partially activating opioid receptors in the brain. This reduces withdrawal discomfort, lowers cravings, and creates a \'ceiling effect\' that prevents feeling high, making it safer than other opioids.') }}</textarea>
                </div>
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

