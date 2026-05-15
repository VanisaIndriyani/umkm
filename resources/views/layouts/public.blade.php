<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Promosi UMKM')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark navbar-public sticky-top">
    <div class="container">
        <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="{{ route('home') }}">
            <span class="brand-dot"></span>
            Promosi UMKM
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="bi bi-house-door me-1"></i>Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.umkm') ? 'active' : '' }}" href="{{ route('public.umkm') }}">
                        <i class="bi bi-shop me-1"></i>Data UMKM
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.produk*') ? 'active' : '' }}" href="{{ route('public.produk') }}">
                        <i class="bi bi-bag me-1"></i>Produk
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.tentang') ? 'active' : '' }}" href="{{ route('public.tentang') }}">
                        <i class="bi bi-info-circle me-1"></i>Tentang Kami
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.kontak') ? 'active' : '' }}" href="{{ route('public.kontak') }}">
                        <i class="bi bi-telephone me-1"></i>Kontak
                    </a>
                </li>
            </ul>
            <div class="ms-lg-3 mt-2 mt-lg-0">
                <a class="btn btn-light btn-sm login-btn w-100 w-lg-auto" href="{{ route('login') }}">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Login
                </a>
            </div>
        </div>
    </div>
</nav>

<main class="py-4">
    <div class="container">
        @include('partials.alert')
    </div>
    @yield('content')
</main>

<footer class="footer footer-public mt-5">
    <div class="container py-5">
        <div class="row g-4 align-items-start">
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="brand-dot bg-white"></span>
                    <div class="fw-semibold fs-5 text-white">Promosi UMKM</div>
                </div>
                <div class="text-white-50">
                    Platform promosi UMKM berbasis web untuk membantu UMKM tampil lebih profesional dan mudah ditemukan.
                </div>
                <div class="d-flex gap-2 mt-3">
                    <a class="btn btn-light btn-sm rounded-pill" href="{{ route('public.produk') }}"><i class="bi bi-bag me-1"></i>Produk</a>
                    <a class="btn btn-outline-light btn-sm rounded-pill" href="{{ route('public.umkm') }}"><i class="bi bi-shop me-1"></i>UMKM</a>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="fw-semibold mb-2 text-white">Menu</div>
                <ul class="list-unstyled small mb-0 footer-links">
                    <li><a class="text-decoration-none" href="{{ route('home') }}">Home</a></li>
                    <li><a class="text-decoration-none" href="{{ route('public.umkm') }}">Data UMKM</a></li>
                    <li><a class="text-decoration-none" href="{{ route('public.produk') }}">Produk</a></li>
                    <li><a class="text-decoration-none" href="{{ route('public.tentang') }}">Tentang Kami</a></li>
                    <li><a class="text-decoration-none" href="{{ route('public.kontak') }}">Kontak</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-4">
                <div class="fw-semibold mb-2 text-white">Kontak</div>
                <div class="small d-flex flex-column gap-2 footer-contact">
                    <div class="d-flex align-items-start gap-2">
                        <span class="footer-ic"><i class="bi bi-envelope"></i></span>
                        <div>{{ \App\Models\SiteSetting::getValue('contact_email', 'admin@gmail.com') }}</div>
                    </div>
                    <div class="d-flex align-items-start gap-2">
                        <span class="footer-ic"><i class="bi bi-telephone"></i></span>
                        <div>{{ \App\Models\SiteSetting::getValue('contact_no_hp', '-') }}</div>
                    </div>
                    <div class="d-flex align-items-start gap-2">
                        <span class="footer-ic"><i class="bi bi-geo-alt"></i></span>
                        <div>{{ \App\Models\SiteSetting::getValue('contact_alamat', '-') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom mt-4 pt-3 small d-flex justify-content-between flex-wrap gap-2">
            <div class="text-white-50">&copy; {{ date('Y') }} Promosi UMKM</div>
            <div class="text-white-50">Dibuat dengan Laravel & Bootstrap 5</div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
