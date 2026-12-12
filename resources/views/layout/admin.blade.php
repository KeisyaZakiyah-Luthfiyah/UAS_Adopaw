<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin') - Adopaw</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <!-- Navbar Khusus Admin -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Admin Adopaw</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navAdmin">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navAdmin">
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.hewan.*') ? 'active' : '' }}" href="{{ route('admin.hewan.index') }}">Data Hewan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.adopsi.*') ? 'active' : '' }}" href="{{ route('admin.adopsi.index') }}">Pengajuan Adopsi</a>
          </li>
        </ul>

        <div class="d-flex align-items-center gap-2">
          <a href="{{ route('profile.edit') }}" class="btn btn-outline-info btn-sm">{{ Auth::user()->name }}</a>
          <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">Logout</button>
          </form>
        </div>
      </div>
    </div>
  </nav>

  <!-- Konten Utama -->
  <div class="container my-4">
    <h3 class="mb-1">@yield('title')</h3>
    <p class="text-muted mb-3">@yield('subtitle')</p>

    <div class="card">
      <div class="card-body">
        @yield('content')
      </div>
    </div>
  </div>

  <footer class="text-center text-muted py-3 border-top bg-white mt-5">
    <small>&copy; {{ date('Y') }} Adopaw - Panel Admin</small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
