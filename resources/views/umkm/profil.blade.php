@extends('layouts.umkm')

@section('title', 'Profil Usaha - UMKM')
@section('header_title', 'Profil Usaha')
@section('header_subtitle', 'Lengkapi informasi usaha agar tampil menarik di publik')

@section('content')
    <div class="row g-3">
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="fw-semibold mb-2">Foto Usaha</div>
                    <div class="ratio ratio-16x9 bg-light rounded-4 overflow-hidden">
                        <img class="object-fit-cover w-100 h-100" src="{{ $umkm->foto_usaha ? asset('storage/'.$umkm->foto_usaha) : 'https://placehold.co/800x450?text=UMKM' }}" alt="{{ $umkm->nama_usaha }}">
                    </div>
                    <div class="text-secondary small mt-2">Maksimal 2MB. Format: jpg, png, webp.</div>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <form method="post" action="{{ route('umkm.profil.update') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Usaha</label>
                                <input type="text" name="nama_usaha" class="form-control" value="{{ old('nama_usaha', $umkm->nama_usaha) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Pemilik</label>
                                <input type="text" name="nama_pemilik" class="form-control" value="{{ old('nama_pemilik', $umkm->nama_pemilik) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kategori</label>
                                <input type="text" name="kategori" class="form-control" value="{{ old('kategori', $umkm->kategori) }}" placeholder="Contoh: Kuliner, Fashion, Kerajinan">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. HP</label>
                                <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $umkm->no_hp) }}" placeholder="08xxxxxxxxxx">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat usaha">{{ old('alamat', $umkm->alamat) }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control" rows="4" placeholder="Ceritakan singkat tentang usaha">{{ old('deskripsi', $umkm->deskripsi) }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Upload Foto Usaha (opsional)</label>
                                <input type="file" name="foto_usaha" class="form-control" accept="image/*">
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <button class="btn btn-success" type="submit"><i class="bi bi-save me-1"></i>Simpan</button>
                            <a class="btn btn-outline-secondary" href="{{ route('public.umkm') }}" target="_blank">Lihat Publik</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
