@extends('layouts.umkm')

@section('title', 'Edit Produk - UMKM')
@section('header_title', 'Edit Produk')
@section('header_subtitle', 'Perbarui informasi produk')

@section('content')
    <div class="row g-3">
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="fw-semibold mb-2">Foto Produk</div>
                    <div class="ratio ratio-4x3 bg-light rounded-4 overflow-hidden">
                        <img class="object-fit-cover w-100 h-100" src="{{ $product->foto_produk ? asset('storage/'.$product->foto_produk) : 'https://placehold.co/900x675?text=Produk' }}" alt="{{ $product->nama_produk }}">
                    </div>
                    <div class="text-secondary small mt-2">Upload foto baru jika ingin mengganti.</div>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <form method="post" action="{{ route('umkm.produk.update', $product->id) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Produk</label>
                                <input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk', $product->nama_produk) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Harga</label>
                                <input type="text" name="harga" class="form-control rupiah" value="{{ old('harga', number_format((int) $product->harga, 0, ',', '.')) }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $product->deskripsi) }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Upload Foto Produk (opsional)</label>
                                <input type="file" name="foto_produk" class="form-control" accept="image/*">
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <button class="btn btn-success" type="submit"><i class="bi bi-save me-1"></i>Simpan</button>
                            <a class="btn btn-outline-secondary" href="{{ route('umkm.produk') }}">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
