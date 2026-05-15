@extends('layouts.umkm')

@section('title', 'Produk Saya - UMKM')
@section('header_title', 'Produk Saya')
@section('header_subtitle', 'Kelola produk yang ditampilkan ke publik')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <div class="fw-semibold fs-5">{{ $umkm->nama_usaha }}</div>
            <div class="text-secondary small">Total produk: {{ $products->total() }}</div>
        </div>
        <a class="btn btn-success" href="{{ route('umkm.produk.create') }}"><i class="bi bi-plus-circle me-1"></i>Tambah Produk</a>
    </div>

    @if ($products->count() === 0)
        <div class="empty-state">
            <div class="fw-semibold">Belum ada produk.</div>
            <div class="text-secondary">Klik tombol Tambah Produk untuk mulai mengunggah.</div>
        </div>
    @else
        <div class="row g-3">
            @foreach ($products as $product)
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card product-card card-hover h-100">
                        <div class="ratio ratio-4x3">
                            <img class="product-img" src="{{ $product->foto_produk ? asset('storage/'.$product->foto_produk) : 'https://placehold.co/600x450?text=Produk' }}" alt="{{ $product->nama_produk }}">
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div class="fw-semibold line-clamp-1">{{ $product->nama_produk }}</div>
                                @if ($product->status === 'aktif')
                                    <span class="badge text-bg-success">Aktif</span>
                                @else
                                    <span class="badge text-bg-secondary">Nonaktif</span>
                                @endif
                            </div>
                            <div class="text-success fw-bold">Rp {{ number_format((int) $product->harga, 0, ',', '.') }}</div>
                            <div class="text-secondary small line-clamp-2">{{ $product->deskripsi ?? 'Deskripsi belum tersedia.' }}</div>

                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <a class="btn btn-outline-success btn-sm" href="{{ route('umkm.produk.edit', $product->id) }}"><i class="bi bi-pencil-square me-1"></i>Edit</a>
                                <a class="btn btn-success btn-sm" href="{{ route('public.produk.show', $product->id) }}" target="_blank">Detail Publik</a>
                                <form method="post" action="{{ route('umkm.produk.delete', $product->id) }}" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    <button class="btn btn-outline-danger btn-sm" type="submit"><i class="bi bi-trash me-1"></i>Hapus</button>
                                </form>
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
@endsection
