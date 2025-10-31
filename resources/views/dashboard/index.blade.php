<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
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
    .sent-message { background:#16a34a; color:#fff; padding:12px 16px; border-radius:8px; }
    .error-message { background:#dc2626; color:#fff; padding:12px 16px; border-radius:8px; }
  </style>
</head>
<body>
  <div class="layout">
    <aside class="sidebar">
      <div class="brand">Admin Panel</div>
      <nav>
        <a href="{{ route('dashboard') }}" class="active">Dashboard</a>
        <a href="{{ route('dashboard.all-forms') }}">All Forms</a>
        <a href="{{ route('dashboard.topbar') }}">Top Bar</a>
        <a href="{{ route('dashboard.hero') }}">Hero Section</a>
        <a href="{{ route('dashboard.about-us') }}">About Us</a>
        <a href="{{ route('dashboard.pricing') }}">Pricing</a>
        <a href="{{ route('dashboard.contact') }}">Contact</a>
        <a href="#" onclick="document.getElementById('logoutForm').submit(); return false;">Logout</a>
        <form id="logoutForm" method="post" action="{{ route('logout') }}">@csrf</form>
      </nav>
    </aside>
    <main class="content">
      <div class="container-fluid">
        

        <div class="row g-4">
          <div class="col-lg-3 col-md-6">
            <div class="card text-white bg-primary">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <h5 class="card-title mb-0">Total Submissions</h5>
                    <h2 class="mb-0 mt-2">{{ \App\Models\ContactSubmission::count() }}</h2>
                  </div>
                  <div style="font-size: 2.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                      <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z"/>
                    </svg>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <div class="col-lg-3 col-md-6">
            <div class="card text-white bg-success">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <h5 class="card-title mb-0">Today's Submissions</h5>
                    <h2 class="mb-0 mt-2">{{ \App\Models\ContactSubmission::whereDate('created_at', \Carbon\Carbon::today())->count() }}</h2>
                  </div>
                  <div style="font-size: 2.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                      <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                      <path d="M10.97 4.97a.75.75 0 0 1 1.071 1.05l-3.992 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425z"/>
                    </svg>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="card text-white bg-warning">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <h5 class="card-title mb-0">This Week</h5>
                    <h2 class="mb-0 mt-2">{{ \App\Models\ContactSubmission::whereBetween('created_at', [\Carbon\Carbon::now()->startOfWeek(), \Carbon\Carbon::now()->endOfWeek()])->count() }}</h2>
                  </div>
                  <div style="font-size: 2.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                      <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z"/>
                      <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0"/>
                    </svg>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="card text-white bg-info">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <h5 class="card-title mb-0">This Month</h5>
                    <h2 class="mb-0 mt-2">{{ \App\Models\ContactSubmission::whereMonth('created_at', \Carbon\Carbon::now()->month)->count() }}</h2>
                  </div>
                  <div style="font-size: 2.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                      <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/>
                    </svg>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row g-4 mt-2">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-body">
                <h4 class="mb-3">Recent Activity</h4>
                <p class="mb-0">Welcome to your dashboard. Use the sidebar to navigate to All Forms or Top Bar settings.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</body>
</html>

