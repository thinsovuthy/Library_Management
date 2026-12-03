<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>RUPP Library</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background: #f8f9fa; }
    .navbar { background: #198754; }
    .nav-link { color: rgba(255,255,255,.6) !important; }
    .nav-link.active { color: #fff !important; }
    .card-footer nav .d-sm-flex > div:first-child { display: none; }
    .page-link { color: #198754; }
    .page-link:hover { color: #146c43; }
    .page-item.active .page-link { background-color: #198754; border-color: #198754; color: #fff; }
  </style>
</head>
<body class="d-flex flex-column min-vh-100">
  <nav class="navbar navbar-expand navbar-dark">
    <div class="container">
      <a class="navbar-brand fw-semibold" href="{{ url('/') }}"><i class="bi bi-book-half me-2"></i>RUPP Library</a>
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/about') }}">About</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}">Books</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}" href="{{ route('members.index') }}">Members</a></li>
      </ul>
      <a href="{{ route('books.create') }}" class="btn btn-light btn-sm"><i class="bi bi-plus-lg"></i> New book</a>
    </div>
  </nav>

  <main class="container py-4 flex-grow-1">
    @if (session('success'))
      <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif
    @yield('content')
  </main>

  <footer class="bg-white border-top text-center text-secondary small py-3">
    Web &amp; Cloud Technology | Faculty of Engineering, RUPP
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>