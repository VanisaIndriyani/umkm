<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin - Promosi UMKM')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="bg-light admin-ui">
<div class="d-flex app-shell">
    <div class="offcanvas-lg offcanvas-start sidebar-green min-vh-100" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
        <div class="offcanvas-header">
            <div class="d-flex align-items-center gap-2" id="adminSidebarLabel">
                <span class="brand-dot bg-white"></span>
                <div class="fw-semibold text-white">Promosi UMKM</div>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column h-100">
            <div class="small text-white-50 mb-3">Panel Admin</div>
            <ul class="nav nav-pills flex-column gap-1 sidebar-nav">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.home*') ? 'active' : '' }}" href="{{ route('admin.home') }}">
                        <i class="bi bi-house-door me-2"></i>Kelola Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.umkm*') ? 'active' : '' }}" href="{{ route('admin.umkm') }}">
                        <i class="bi bi-shop me-2"></i>Data UMKM
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.produk*') ? 'active' : '' }}" href="{{ route('admin.produk') }}">
                        <i class="bi bi-bag me-2"></i>Produk
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.tentang*') ? 'active' : '' }}" href="{{ route('admin.tentang') }}">
                        <i class="bi bi-info-circle me-2"></i>Tentang Kami
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.kontak*') ? 'active' : '' }}" href="{{ route('admin.kontak') }}">
                        <i class="bi bi-telephone me-2"></i>Kontak
                    </a>
                </li>
            </ul>
            <div class="mt-auto pt-3 sidebar-footer">
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-light w-100" type="submit"><i class="bi bi-box-arrow-right me-1"></i>Logout</button>
                </form>
            </div>
        </div>
    </div>

    <div class="flex-grow-1 app-content">
        <header class="admin-header bg-white border-bottom">
            <div class="container-fluid py-3 d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-success d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar">
                        <i class="bi bi-list"></i>
                    </button>
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="badge text-bg-success-subtle text-success-emphasis border">Admin</span>
                            <div class="fw-semibold">@yield('header_title', 'Dashboard')</div>
                        </div>
                        <div class="small text-secondary">@yield('header_subtitle', 'Kelola sistem promosi UMKM')</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="d-none d-md-flex align-items-center gap-2">
                        @yield('header_actions')
                    </div>
                    <div class="text-end d-none d-md-block">
                        <div class="small text-secondary">Login sebagai</div>
                        <div class="fw-semibold">{{ auth()->user()->name ?? 'Admin' }}</div>
                    </div>
                    <div class="avatar-circle">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                </div>
            </div>
        </header>

        <main class="container-fluid py-4 app-main">
            @include('partials.alert')
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
