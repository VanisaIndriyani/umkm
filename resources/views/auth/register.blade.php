@extends('layouts.public')

@section('title', 'Registrasi UMKM - Promosi UMKM')

@section('content')
    <section class="auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-9">
                <div class="card auth-card border-0 shadow-sm">
                    <div class="card-body p-4 p-lg-5">
                        <div class="d-flex align-items-start justify-content-between flex-wrap gap-2 mb-4">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <div class="icon-circle bg-success-subtle text-success"><i class="bi bi-person-plus"></i></div>
                                    <div class="fw-semibold fs-4">Registrasi Akun UMKM</div>
                                </div>
                                <div class="text-secondary">Buat akun untuk mengelola profil usaha dan produk.</div>
                            </div>
                            <a href="{{ route('login') }}" class="btn btn-outline-success btn-sm"><i class="bi bi-box-arrow-in-right me-1"></i>Login</a>
                        </div>

                        <form method="post" action="{{ route('register.post') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="auth-section-title">
                                        <div class="fw-semibold">Data Akun</div>
                                        <div class="text-secondary small">Informasi untuk login pelaku UMKM.</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nama Pemilik</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white"><i class="bi bi-person"></i></span>
                                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
                                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white"><i class="bi bi-lock"></i></span>
                                        <input id="registerPassword" type="password" name="password" class="form-control" required>
                                        <button class="btn btn-outline-secondary password-toggle" type="button" data-password-target="#registerPassword" aria-label="Tampilkan password">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Konfirmasi Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white"><i class="bi bi-lock"></i></span>
                                        <input id="registerPasswordConfirm" type="password" name="password_confirmation" class="form-control" required>
                                        <button class="btn btn-outline-secondary password-toggle" type="button" data-password-target="#registerPasswordConfirm" aria-label="Tampilkan password">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="col-12"><hr class="my-2"></div>

                                <div class="col-12">
                                    <div class="auth-section-title">
                                        <div class="fw-semibold">Data Usaha</div>
                                        <div class="text-secondary small">Informasi usaha yang tampil di publik.</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nama Usaha</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white"><i class="bi bi-shop"></i></span>
                                        <input type="text" name="nama_usaha" class="form-control" value="{{ old('nama_usaha') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Kategori</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white"><i class="bi bi-tags"></i></span>
                                        <input type="text" name="kategori" class="form-control" value="{{ old('kategori') }}" placeholder="Contoh: Kuliner, Fashion, Kerajinan">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">No. HP</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white"><i class="bi bi-telephone"></i></span>
                                        <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Foto Usaha (opsional)</label>
                                    <input type="file" name="foto_usaha" class="form-control" accept="image/*">
                                    <div class="small text-secondary mt-1">Maksimal 2MB.</div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Alamat</label>
                                    <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat usaha">{{ old('alamat') }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Deskripsi (opsional)</label>
                                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Ceritakan singkat tentang usaha Anda">{{ old('deskripsi') }}</textarea>
                                </div>
                            </div>

                            <div class="d-grid d-sm-flex gap-2 mt-4">
                                <button class="btn btn-success btn-lg" type="submit"><i class="bi bi-person-plus me-1"></i>Daftar</button>
                                <a class="btn btn-outline-secondary btn-lg" href="{{ route('home') }}">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="text-center mt-3 small text-secondary">
                    Dengan mendaftar, Anda setuju menggunakan platform ini untuk promosi UMKM.
                </div>
            </div>
        </div>
    </div>
    </section>
@endsection
