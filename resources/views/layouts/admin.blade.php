<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') | Minisoccer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-md navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-white" href="{{ route('admin.dashboard') }}"><i class="bi bi-trophy-fill"></i> Admin Minisoccer</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminMenu" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.lapangan.*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.lapangan.index') }}"><i class="bi bi-geo-alt"></i> Lapangan</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.booking.*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.booking.index') }}"><i class="bi bi-calendar-check"></i> Booking</a></li>
            </ul>
            <div class="d-flex gap-2 align-items-center">
                <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-up-right"></i> Lihat Website</a>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                </form>
            </div>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    @include('partials.alerts')
    @yield('content')
</main>

<footer class="text-center text-muted small py-3">&copy; {{ date('Y') }} Minisoccer</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
