@extends('layouts.umkm')

@section('title', 'Tambah Produk - UMKM')
@section('header_title', 'Tambah Produk')
@section('header_subtitle', 'Upload produk baru untuk ditampilkan di publik')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form method="post" action="{{ route('umkm.produk.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Harga</label>
                        <input type="text" name="harga" class="form-control rupiah" value="{{ old('harga') }}" placeholder="Contoh: 25000" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4" placeholder="Deskripsi singkat produk">{{ old('deskripsi') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Foto Produk</label>
                        <input type="file" name="foto_produk" class="form-control" accept="image/*" required>
                        <div class="small text-secondary mt-1">Wajib diisi. Maksimal 2MB.</div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <button class="btn btn-success" type="submit"><i class="bi bi-save me-1"></i>Simpan</button>
                    <a class="btn btn-outline-secondary" href="{{ route('umkm.produk') }}">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
