@extends('layouts.public')

@section('title', 'Kontak - Promosi UMKM')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge bg-success-subtle text-success-emphasis">Kontak</span>
                <span class="badge text-bg-light border"><i class="bi bi-chat-dots me-1 text-success"></i>Hubungi Kami</span>
            </div>
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <h1 class="fw-bold display-6 mb-2">Kontak Promosi UMKM</h1>
                    <div class="text-secondary fs-5">Informasi kontak untuk pertanyaan, kerja sama, dan dukungan.</div>
                </div>
                <div class="col-lg-4">
                    <div class="hero-mini-card">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="icon-circle bg-success-subtle text-success"><i class="bi bi-clock"></i></div>
                            <div class="fw-semibold">Respon Cepat</div>
                        </div>
                        <div class="text-secondary small">Kami usahakan membalas secepat mungkin di jam kerja.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="icon-circle bg-success-subtle text-success"><i class="bi bi-envelope"></i></div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold">Email</div>
                                        <div class="text-secondary small">Untuk pertanyaan umum</div>
                                        <div class="fw-semibold mt-1">{{ $contact['email'] }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="icon-circle bg-success-subtle text-success"><i class="bi bi-telephone"></i></div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold">No. HP</div>
                                        <div class="text-secondary small">Untuk komunikasi cepat</div>
                                        <div class="fw-semibold mt-1">{{ $contact['no_hp'] }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card shadow-sm">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="icon-circle bg-success-subtle text-success"><i class="bi bi-geo-alt"></i></div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold">Alamat</div>
                                        <div class="text-secondary small">Informasi lokasi</div>
                                        <div class="fw-semibold mt-1">{{ $contact['alamat'] }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <div class="fw-semibold mb-2">Catatan</div>
                        <div class="text-secondary">
                            Pengguna dapat melihat UMKM & produk tanpa login. Pelaku UMKM dapat mendaftar untuk mengelola profil usaha dan produk.
                        </div>
                        <div class="mt-4 p-4 rounded-4 bg-light border">
                            <div class="fw-semibold mb-1">Ingin mendaftarkan UMKM?</div>
                            <div class="text-secondary mb-3">Buat akun UMKM untuk mulai mengunggah produk.</div>
                            <a class="btn btn-success w-100" href="{{ route('register') }}"><i class="bi bi-person-plus me-1"></i>Registrasi UMKM</a>
                        </div>
                    </div>
                </div>
                <div class="card shadow-sm mt-3">
                    <div class="card-body p-4">
                        <div class="fw-semibold mb-2">Aksi Cepat</div>
                        <div class="d-grid gap-2">
                            <a class="btn btn-outline-success" href="{{ route('public.produk') }}"><i class="bi bi-bag me-1"></i>Lihat Produk</a>
                            <a class="btn btn-outline-success" href="{{ route('public.umkm') }}"><i class="bi bi-shop me-1"></i>Lihat UMKM</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
