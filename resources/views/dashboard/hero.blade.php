<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hero Settings</title>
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
    .image-preview { max-width:300px; max-height:200px; margin-top:10px; border-radius:8px; }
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
        <a href="{{ route('dashboard.hero') }}" class="active">Hero Section</a>
        <a href="{{ route('dashboard.about-us') }}">About Us</a>
        <a href="{{ route('dashboard.pricing') }}">Pricing</a>
        <a href="{{ route('dashboard.contact') }}">Contact</a>
        <a href="#" onclick="document.getElementById('logoutForm').submit(); return false;">Logout</a>
        <form id="logoutForm" method="post" action="{{ route('logout') }}">@csrf</form>
      </nav>
    </aside>
    <main class="content">
      <div class="container-fluid">
        <h3 class="mb-4">Hero Section Settings</h3>
        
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
            <form action="{{ route('dashboard.hero.update') }}" method="post" enctype="multipart/form-data">
              @csrf
              <div class="mb-3">
                <label class="form-label">Heading Text</label>
                <textarea name="heading" class="form-control" rows="3" required>{{ old('heading', $hero->heading ?? 'Same day appointment for patients struggling with opioid addiction TEXT OR CALL US NOW') }}</textarea>
                <div class="help-text">The main heading text displayed in the hero section</div>
              </div>
              <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $hero->phone ?? '239-748-1020') }}" required>
                <div class="help-text">Phone number displayed in red color</div>
              </div>
              <div class="mb-3">
                <label class="form-label">Image Filename</label>
                <input type="text" name="image" class="form-control" value="{{ old('image', $hero->image ?? 'image1.png') }}">
                <div class="help-text">Option A: type an existing filename from public/images (e.g., image1.png)</div>
              </div>
              <div class="mb-3">
                <label class="form-label">Upload Image</label>
                <input type="file" name="image_file" class="form-control" accept="image/png,image/jpeg,image/webp">
                <div class="help-text">Option B: upload a new image (PNG, JPG, WEBP). Max 2MB. It will be saved in public/images/</div>
                @if (!empty($hero?->image))
                  <img src="{{ asset('images/' . $hero->image) }}" alt="Current Image" class="image-preview mt-2">
                @endif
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

