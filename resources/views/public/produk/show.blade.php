@extends('layouts.public')

@section('title', 'Detail Produk - Promosi UMKM')

@section('content')
    <div class="container">
        <div class="mb-3">
            <a href="{{ route('public.produk') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card shadow-sm overflow-hidden">
                    <div class="ratio ratio-4x3 bg-light">
                        <img class="object-fit-cover w-100 h-100" src="{{ $product->foto_produk ? asset('storage/'.$product->foto_produk) : 'https://placehold.co/900x675?text=Produk' }}" alt="{{ $product->nama_produk }}">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between gap-2">
                            <div>
                                <div class="fw-semibold fs-4">{{ $product->nama_produk }}</div>
                                <div class="text-secondary">Oleh: <span class="fw-semibold">{{ $product->umkm?->nama_usaha }}</span></div>
                            </div>
                            @if ($product->umkm?->kategori)
                                <span class="badge text-bg-success-subtle text-success-emphasis">{{ $product->umkm->kategori }}</span>
                            @endif
                        </div>

                        <div class="fs-3 fw-bold text-success mt-3">Rp {{ number_format((int) $product->harga, 0, ',', '.') }}</div>

                        <div class="mt-3">
                            <div class="fw-semibold mb-1">Deskripsi</div>
                            <div class="text-secondary">{{ $product->deskripsi ?? 'Deskripsi belum tersedia.' }}</div>
                        </div>

                        <div class="mt-4 p-3 bg-light rounded-4 border">
                            <div class="fw-semibold mb-2">Info UMKM</div>
                            <div class="small text-secondary d-flex flex-column gap-1">
                                <div class="d-flex gap-2"><i class="bi bi-shop"></i><span>{{ $product->umkm?->nama_usaha }}</span></div>
                                <div class="d-flex gap-2"><i class="bi bi-person"></i><span>{{ $product->umkm?->nama_pemilik }}</span></div>
                                <div class="d-flex gap-2"><i class="bi bi-geo-alt"></i><span>{{ $product->umkm?->alamat ?? '-' }}</span></div>
                                <div class="d-flex gap-2"><i class="bi bi-telephone"></i><span>{{ $product->umkm?->no_hp ?? '-' }}</span></div>
                            </div>
                        </div>

                        <div class="mt-3 d-grid d-sm-flex gap-2">
                            <a class="btn btn-success" href="{{ route('public.kontak') }}"><i class="bi bi-chat-dots me-1"></i>Lihat Kontak</a>
                            <a class="btn btn-outline-success" href="{{ route('public.umkm') }}"><i class="bi bi-shop me-1"></i>Lihat UMKM</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
