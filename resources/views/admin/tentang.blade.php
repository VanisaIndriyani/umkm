@extends('layouts.admin')

@section('title', 'Kelola Tentang Kami - Admin')
@section('header_title', 'Kelola Tentang Kami')
@section('header_subtitle', 'Atur konten halaman Tentang Kami')
@section('header_actions')
    <a class="btn btn-outline-secondary btn-sm" href="{{ route('public.tentang') }}" target="_blank">Lihat Publik</a>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form method="post" action="{{ route('admin.tentang.update') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Judul</label>
                        <input type="text" name="about_title" class="form-control" value="{{ old('about_title', $settings['about_title']) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Konten</label>
                        <textarea name="about_content" class="form-control" rows="8" required>{{ old('about_content', $settings['about_content']) }}</textarea>
                        <div class="small text-secondary mt-1">Teks akan ditampilkan dengan format baris baru sesuai input.</div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-success" type="submit"><i class="bi bi-save me-1"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
