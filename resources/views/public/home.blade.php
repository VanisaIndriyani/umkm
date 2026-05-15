@extends('layouts.public')

@section('title', 'Promosi UMKM - Home')

@section('content')
    <section class="hero-section hero-enhanced">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                
                    <h1 class="display-5 fw-bold text-dark mb-2 hero-title">{{ \App\Models\SiteSetting::getValue('hero_title', 'Promosi UMKM') }}</h1>
                    <p class="text-secondary mb-4 fs-5 hero-subtitle">{{ \App\Models\SiteSetting::getValue('hero_subtitle', 'Temukan UMKM dan produk terbaik di sekitar Anda.') }}</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('public.produk') }}" class="btn btn-success btn-lg">
                            <i class="bi bi-bag me-1"></i>Lihat Produk
                        </a>
                        <a href="{{ route('public.umkm') }}" class="btn btn-outline-success btn-lg">
                            <i class="bi bi-shop me-1"></i>Lihat UMKM
                        </a>
                    </div>
                    <div class="row g-2 mt-4">
                        <div class="col-6 col-md-4">
                            <div class="hero-kpi">
                                <div class="hero-kpi-icon"><i class="bi bi-shop"></i></div>
                                <div>
                                    <div class="hero-kpi-value">{{ \App\Models\Umkm::query()->where('status','aktif')->count() }}</div>
                                    <div class="hero-kpi-label">UMKM Aktif</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="hero-kpi">
                                <div class="hero-kpi-icon"><i class="bi bi-bag"></i></div>
                                <div>
                                    <div class="hero-kpi-value">{{ \App\Models\Product::query()->where('status','aktif')->count() }}</div>
                                    <div class="hero-kpi-label">Produk Aktif</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="hero-kpi">
                                <div class="hero-kpi-icon"><i class="bi bi-search"></i></div>
                                <div>
                                    <div class="hero-kpi-value">Cari</div>
                                    <div class="hero-kpi-label">Produk / UMKM</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-card p-4 p-lg-5 hero-search-card">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                            <div class="fw-semibold">Cari Produk atau UMKM</div>
                            <span class="badge bg-success-subtle text-success-emphasis"><i class="bi bi-arrow-right-short"></i>Mulai dari sini</span>
                        </div>
                        <form action="{{ route('public.produk') }}" method="get" class="row g-2">
                            <div class="col-12">
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                                    <input type="text" class="form-control" name="q" placeholder="Contoh: keripik, kopi, batik, kuliner...">
                                </div>
                            </div>
                            <div class="col-12 d-grid d-sm-flex gap-2">
                                <button class="btn btn-success btn-lg" type="submit">Cari Produk</button>
                                <a class="btn btn-outline-light btn-lg btn-soft" href="{{ route('public.umkm') }}">Cari UMKM</a>
                            </div>
                        </form>
                        <div class="mt-3 small text-secondary">
                            Tip: gunakan kata kunci kategori atau nama usaha untuk hasil yang lebih tepat.
                        </div>
                    </div>
                  
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="section-card h-100">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="icon-circle bg-success-subtle text-success"><i class="bi bi-stars"></i></div>
                            <div class="fw-semibold">Tentang Promosi UMKM</div>
                        </div>
                        <div class="text-secondary">{{ $aboutRingkas }}</div>
                        <a class="btn btn-outline-success mt-3" href="{{ route('public.tentang') }}">Baca Selengkapnya</a>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="section-heading mb-3">
                        <div>
                            <div class="fw-semibold fs-4">Kenapa Promosi UMKM?</div>
                            <div class="text-secondary">Tampilan modern untuk promosi yang lebih meyakinkan.</div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="mini-stat">
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <div>
                                        <div class="text-secondary small">UMKM Aktif</div>
                                        <div class="fs-4 fw-bold">{{ \App\Models\Umkm::query()->where('status','aktif')->count() }}</div>
                                    </div>
                                    <div class="icon-circle bg-success-subtle text-success"><i class="bi bi-shop"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mini-stat">
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <div>
                                        <div class="text-secondary small">Produk Aktif</div>
                                        <div class="fs-4 fw-bold">{{ \App\Models\Product::query()->where('status','aktif')->count() }}</div>
                                    </div>
                                    <div class="icon-circle bg-success-subtle text-success"><i class="bi bi-bag"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mini-stat">
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <div>
                                        <div class="text-secondary small">Akses Publik</div>
                                        <div class="fs-4 fw-bold">Tanpa Login</div>
                                    </div>
                                    <div class="icon-circle bg-success-subtle text-success"><i class="bi bi-shield-check"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                 
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white border-top border-bottom">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
                <div>
                    <div class="fw-semibold fs-4">UMKM Terbaru</div>
                    <div class="text-secondary">Temukan usaha terbaru yang bergabung.</div>
                </div>
                <a href="{{ route('public.umkm') }}" class="btn btn-outline-success">Lihat Semua</a>
            </div>

            @if ($umkms->count() === 0)
                <div class="empty-state">
                    <div class="fw-semibold">Belum ada data UMKM.</div>
                    <div class="text-secondary">Silakan registrasi UMKM untuk mulai menambahkan data usaha.</div>
                </div>
            @else
                <div class="row g-3">
                    @foreach ($umkms as $umkm)
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card umkm-card card-hover h-100">
                                <div class="ratio ratio-16x9 bg-light">
                                    <img class="object-fit-cover w-100 h-100" src="{{ $umkm->foto_usaha ? asset('storage/'.$umkm->foto_usaha) : 'https://placehold.co/800x450?text=UMKM' }}" alt="{{ $umkm->nama_usaha }}">
                                </div>
                                <div class="card-body">
                                    <div class="d-flex align-items-start justify-content-between gap-2">
                                        <div>
                                            <div class="fw-semibold">{{ $umkm->nama_usaha }}</div>
                                            <div class="text-secondary small">{{ $umkm->nama_pemilik }}</div>
                                        </div>
                                        @if ($umkm->kategori)
                                            <span class="badge text-bg-success-subtle text-success-emphasis">{{ $umkm->kategori }}</span>
                                        @endif
                                    </div>
                                    <div class="text-secondary small mt-2 d-flex align-items-start gap-2">
                                        <i class="bi bi-geo-alt"></i>
                                        <span class="line-clamp-2">{{ $umkm->alamat ?? '-' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
                <div>
                    <div class="fw-semibold fs-4">Produk Terbaru</div>
                    <div class="text-secondary">Produk yang baru diunggah oleh UMKM.</div>
                </div>
                <a href="{{ route('public.produk') }}" class="btn btn-outline-success">Lihat Semua</a>
            </div>

            @if ($products->count() === 0)
                <div class="empty-state">
                    <div class="fw-semibold">Belum ada produk.</div>
                    <div class="text-secondary">Pelaku UMKM bisa menambahkan produk dari dashboard.</div>
                </div>
            @else
                <div class="row g-3">
                    @foreach ($products as $product)
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="card product-card product-card-sm card-hover h-100">
                                <div class="ratio ratio-16x9">
                                    <img class="product-img" src="{{ $product->foto_produk ? asset('storage/'.$product->foto_produk) : 'https://placehold.co/600x450?text=Produk' }}" alt="{{ $product->nama_produk }}">
                                </div>
                                <div class="card-body">
                                    <div class="d-flex align-items-start justify-content-between gap-2">
                                        <div class="fw-semibold line-clamp-1">{{ $product->nama_produk }}</div>
                                        @if ($product->umkm?->kategori)
                                            <span class="badge text-bg-success-subtle text-success-emphasis">{{ $product->umkm->kategori }}</span>
                                        @endif
                                    </div>
                                    <div class="text-success fw-bold">Rp {{ number_format((int) $product->harga, 0, ',', '.') }}</div>
                                    <div class="text-secondary small line-clamp-2">{{ $product->deskripsi ?? 'Deskripsi belum tersedia.' }}</div>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="small text-secondary">{{ $product->umkm?->nama_usaha }}</div>
                                        <a href="{{ route('public.produk.show', $product->id) }}" class="btn btn-success btn-sm px-3">Detail</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
