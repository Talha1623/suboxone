<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>All Forms</title>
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
    .btn-outline-secondary, .btn-outline-danger { border-radius:6px; }
  </style>
</head>
<body>
  <div class="layout">
    <aside class="sidebar">
      <div class="brand">Admin Panel</div>
      <nav>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('dashboard.all-forms') }}" class="active">All Forms</a>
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
        <h3 class="mb-4">All Contact Form Submissions</h3>
        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <table class="table">
                <thead>
                  <tr><th>Name</th><th>Email</th><th>Phone</th><th>Date</th><th style="width:160px;">Actions</th></tr>
                </thead>
                <tbody>
                  @forelse ($submissions as $s)
                    <tr>
                      <td>{{ $s->name }}</td>
                      <td>{{ $s->email }}</td>
                      <td>{{ $s->phone }}</td>
                      <td>{{ $s->created_at->format('Y-m-d H:i') }}</td>
                      <td>
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('submissions.view', $s) }}">View</a>
                        <form action="{{ route('submissions.delete', $s) }}" method="post" style="display:inline-block;" onsubmit="return confirm('Delete this submission?');">
                          @csrf
                          @method('DELETE')
                          <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                        </form>
                      </td>
                    </tr>
                  @empty
                    <tr><td colspan="5">No submissions yet.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
            {{ $submissions->links() }}
          </div>
        </div>
      </div>
    </main>
  </div>
</body>
</html>

