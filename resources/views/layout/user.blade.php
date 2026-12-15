
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Adopaw - Adopsi Hewan')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #09173e;">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('user.beranda') }}">Adopaw</a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navUser">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navUser">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.beranda') ? 'active' : '' }}"
                           href="{{ route('user.beranda') }}">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.katalog-hewan', 'user.hewan.detail') ? 'active' : '' }}"
                           href="{{ route('user.katalog-hewan') }}">Katalog Hewan</a>
                    </li>

                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('user.adopsi.riwayat') ? 'active' : '' }}"
                               href="{{ route('user.adopsi.riwayat') }}">Riwayat Adopsi</a>
                        </li>
                    @endauth
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-sm" style="background-color: #263A73; color: white;">Sign In</a>
                        <a href="{{ route('register') }}" class="btn btn-sm" style="background-color: #ffffff; color: black;">Sign Up</a>
                    @endguest

                    @auth
                        <a href="{{ route('profile.edit') }}" class="btn btn-sm" style="background-color: #263A73; color: white; border-radius: 0.375rem;">
                            Profil ({{ Auth::user()->name }})
                        </a>

                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-3">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <main class="container my-4 flex-grow-1">
        @yield('content')
    </main>

    <footer class="text-center text-muted py-3 border-top bg-white mt-auto">
        <small>&copy; {{ date('Y') }} Adopaw - Website Adopsi Hewan</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

</body>
</html>
