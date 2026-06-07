<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Persebaran Masjid Marelan')</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', sans-serif; }
        .sidebar { min-height: 100vh; background: #1a472a; }
        .sidebar a { color: #ccc; text-decoration: none; }
        .sidebar a:hover, .sidebar a.active { color: #fff; background: #2d6a4f; border-radius: 8px; }
        .sidebar .nav-link { padding: 10px 15px; margin: 3px 0; }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .btn-primary { background: #2d6a4f; border-color: #2d6a4f; }
        .btn-primary:hover { background: #1a472a; border-color: #1a472a; }
    </style>
    @yield('styles')
</head>
<body>

@auth
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar p-3" style="width: 250px; min-width: 250px;">
        <div class="text-center mb-4">
            <i class="fas fa-mosque fa-2x text-white"></i>
            <h6 class="text-white mt-2">GIS Masjid Marelan</h6>
        </div>
        <nav class="nav flex-column">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
            </a>
            <a href="{{ route('admin.masjid.index') }}" class="nav-link {{ request()->routeIs('admin.masjid.*') ? 'active' : '' }}">
                <i class="fas fa-mosque me-2"></i> Data Masjid
            </a>
            <a href="{{ route('home') }}" class="nav-link" target="_blank">
                <i class="fas fa-map me-2"></i> Lihat Peta
            </a>
        </nav>
        <div class="mt-auto pt-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-sm btn-danger w-100">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4" style="background: #f8f9fa; min-height: 100vh;">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </div>
</div>
@else
    @yield('content')
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@yield('scripts')
</body>
</html>