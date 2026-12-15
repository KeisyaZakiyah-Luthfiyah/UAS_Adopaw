<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin') - Adopaw</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
  body {
    min-height: 100vh;
  }

  .admin-wrapper {
    display: flex;
    min-height: 100vh;
  }

  /* Sidebar */
  .sidebar {
    width: 250px;
    min-width: 250px;
    background-color: #09173e;
    padding: 20px 15px;
    color: white;
  }

  .sidebar .navbar-brand {
    display: block;
    font-size: 20px;
    margin-bottom: 30px;
    text-decoration: none;
  }

  .sidebar .nav-link {
    color: rgba(255,255,255,0.75);
    padding: 10px 12px;
    border-radius: 5px;
    margin-bottom: 5px;
  }

  .sidebar .nav-link:hover,
  .sidebar .nav-link.active {
    background-color: #263A73;
    color: white;
  }

  /* Konten */
  .main-content {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
  }

  .main-content footer {
      margin-top: auto !important;
  }

  @media (max-width: 768px) {
    .admin-wrapper {
      flex-direction: column;
    }

    .sidebar {
      width: 100%;
      min-width: 0;
    }
  }
</style>
</head>

  <!-- Navbar Khusus Admin -->
  <body class="bg-light">

  <div class="admin-wrapper">

    <!-- Sidebar Admin -->
    <nav class="sidebar">

      <a class="navbar-brand text-white mb-3 fw-bold"
         href="{{ route('admin.dashboard') }}">
        Admin Adopaw
      </a>

      <ul class="navbar-nav">

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
             href="{{ route('admin.dashboard') }}">
            Dashboard
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.hewan.*') ? 'active' : '' }}"
             href="{{ route('admin.hewan.index') }}">
            Data Hewan
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.adopsi.*') ? 'active' : '' }}"
             href="{{ route('admin.adopsi.index') }}">
            Pengajuan Adopsi
          </a>
        </li>

      </ul>

      <hr class="border-secondary">

      <div class="d-flex flex-column gap-2">

        <a href="{{ route('profile.edit') }}"
           class="btn" style="background-color: #263A73; border-color: #263A73; color: white; border-radius: 0.5rem;" >
          {{ Auth::user()->name }}
        </a>

        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" class="btn btn-danger btn-sm w-100 rounded-3">
            Logout
          </button>
        </form>

      </div>

    </nav>

    <!-- Konten Utama -->
    <div class="main-content">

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

    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>

  
