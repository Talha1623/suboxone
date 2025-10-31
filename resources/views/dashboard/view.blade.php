<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Submission Details</title>
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3>Submission Details</h3>
      <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back</a>
    </div>
    <div class="card">
      <div class="card-body">
        <div class="row mb-2"><div class="col-sm-3 fw-bold">Name</div><div class="col-sm-9">{{ $submission->name }}</div></div>
        <div class="row mb-2"><div class="col-sm-3 fw-bold">Email</div><div class="col-sm-9">{{ $submission->email }}</div></div>
        <div class="row mb-2"><div class="col-sm-3 fw-bold">Phone</div><div class="col-sm-9">{{ $submission->phone }}</div></div>
        <div class="row mb-2"><div class="col-sm-3 fw-bold">Message</div><div class="col-sm-9">{{ $submission->message }}</div></div>
        <div class="row mb-2"><div class="col-sm-3 fw-bold">Date</div><div class="col-sm-9">{{ $submission->created_at->format('Y-m-d H:i') }}</div></div>
      </div>
    </div>
  </div>
</body>
</html>

