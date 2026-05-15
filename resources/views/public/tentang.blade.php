@extends('layouts.public')

@section('title', 'Tentang Kami - Promosi UMKM')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge bg-success-subtle text-success-emphasis">Tentang Kami</span>
                <span class="badge text-bg-light border"><i class="bi bi-stars me-1 text-success"></i>Promosi UMKM</span>
            </div>
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <h1 class="fw-bold display-6 mb-2">{{ $title }}</h1>
                    <div class="text-secondary fs-5">Kenali tujuan, manfaat, dan cara kerja platform Promosi UMKM.</div>
                </div>
                <div class="col-lg-4">
                    <div class="hero-mini-card">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="icon-circle bg-success-subtle text-success"><i class="bi bi-shield-check"></i></div>
                            <div class="fw-semibold">Publik Tanpa Login</div>
                        </div>
                        <div class="text-secondary small">Pengguna bisa melihat UMKM & produk yang aktif secara bebas.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body p-4 p-lg-5">
                        <div class="about-content text-secondary" style="white-space: pre-line">{{ $content }}</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <div class="fw-semibold mb-3">Fitur Utama</div>
                        <div class="d-flex flex-column gap-2">
                            <div class="feature-row">
                                <i class="bi bi-person-badge text-success"></i>
                                <div>
                                    <div class="fw-semibold">Admin</div>
                                    <div class="small text-secondary">Kelola konten, UMKM, dan produk.</div>
                                </div>
                            </div>
                            <div class="feature-row">
                                <i class="bi bi-shop text-success"></i>
                                <div>
                                    <div class="fw-semibold">Pelaku UMKM</div>
                                    <div class="small text-secondary">Kelola profil usaha dan produk.</div>
                                </div>
                            </div>
                            <div class="feature-row">
                                <i class="bi bi-search text-success"></i>
                                <div>
                                    <div class="fw-semibold">Pengguna</div>
                                    <div class="small text-secondary">Cari UMKM/produk tanpa login.</div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 d-grid gap-2">
                            <a class="btn btn-success" href="{{ route('public.produk') }}"><i class="bi bi-bag me-1"></i>Lihat Produk</a>
                            <a class="btn btn-outline-success" href="{{ route('public.umkm') }}"><i class="bi bi-shop me-1"></i>Lihat UMKM</a>
                        </div>
                    </div>
                </div>
                <div class="card shadow-sm mt-3">
                    <div class="card-body p-4">
                        <div class="fw-semibold mb-2">Catatan</div>
                        <div class="text-secondary small">
                            Data yang tampil di publik hanya UMKM & produk dengan status aktif.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
