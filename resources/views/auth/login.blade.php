@extends('layouts.public')

@section('title', 'Login - Promosi UMKM')

@section('content')
    <section class="auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-6">
                <div class="card auth-card border-0 shadow-sm overflow-hidden">
                    <div class="row g-0">
                        <div class="col-lg-5 d-none d-lg-block">
                            <div class="auth-side h-100">
                                <div class="auth-side-inner">
                                    <div class="d-flex align-items-center gap-2 mb-3">
                                        <span class="brand-dot bg-white"></span>
                                        <div class="fw-semibold text-white">Promosi UMKM</div>
                                    </div>
                                    <div class="fw-bold text-white fs-4 mb-2">Masuk ke Dashboard</div>
                                    <div class="text-white-50">Admin dan Pelaku UMKM login dari halaman yang sama.</div>

                                    <div class="auth-bullets mt-4">
                                        <div class="auth-bullet">
                                            <i class="bi bi-shield-check"></i>
                                            <span>Role terpisah & aman</span>
                                        </div>
                                        <div class="auth-bullet">
                                            <i class="bi bi-ui-checks-grid"></i>
                                            <span>Kelola UMKM & produk</span>
                                        </div>
                                        <div class="auth-bullet">
                                            <i class="bi bi-phone"></i>
                                            <span>Responsif di HP</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="card-body p-4 p-lg-5">
                                <div class="mb-3">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <div class="icon-circle bg-success-subtle text-success"><i class="bi bi-box-arrow-in-right"></i></div>
                                        <div class="fw-semibold fs-4">Login</div>
                                    </div>
                                    <div class="text-secondary">Silakan masuk untuk melanjutkan.</div>
                                </div>

                                <form method="post" action="{{ route('login.post') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
                                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="bi bi-lock"></i></span>
                                            <input id="loginPassword" type="password" name="password" class="form-control" required>
                                            <button class="btn btn-outline-secondary password-toggle" type="button" data-password-target="#loginPassword" aria-label="Tampilkan password">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                            <label class="form-check-label" for="remember">Ingat saya</label>
                                        </div>
                                        <a class="small link-success text-decoration-none fw-semibold" href="{{ route('register') }}">Buat akun UMKM</a>
                                    </div>
                                    <div class="d-grid">
                                        <button class="btn btn-success btn-lg" type="submit"><i class="bi bi-box-arrow-in-right me-1"></i>Login</button>
                                    </div>
                                </form>

                                <div class="mt-3 small text-secondary">
                                    Kembali ke halaman publik:
                                    <a class="link-secondary text-decoration-none fw-semibold" href="{{ route('home') }}">Home</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </section>
@endsection
