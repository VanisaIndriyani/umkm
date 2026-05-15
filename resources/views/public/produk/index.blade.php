@extends('layouts.public')

@section('title', 'Produk - Promosi UMKM')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
            <div>
                <div class="fw-semibold fs-4">Produk</div>
                <div class="text-secondary">Daftar produk yang tampil di publik (status aktif).</div>
            </div>
            <form class="d-flex gap-2" method="get" action="{{ route('public.produk') }}">
                <input type="text" class="form-control" name="q" value="{{ $q }}" placeholder="Cari produk / UMKM...">
                <button class="btn btn-success" type="submit"><i class="bi bi-search"></i></button>
            </form>
        </div>

        @if ($products->count() === 0)
            <div class="empty-state">
                <div class="fw-semibold">Tidak ada produk ditemukan.</div>
                <div class="text-secondary">Coba ubah kata kunci pencarian.</div>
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
                                <div class="mt-3 d-flex justify-content-between align-items-center">
                                    <div class="small text-secondary line-clamp-1">{{ $product->umkm?->nama_usaha }}</div>
                                    <a class="btn btn-success btn-sm px-3" href="{{ route('public.produk.show', $product->id) }}">Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
