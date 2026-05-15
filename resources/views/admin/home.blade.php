@extends('layouts.admin')

@section('title', 'Kelola Home - Admin')
@section('header_title', 'Kelola Home')
@section('header_subtitle', 'Atur hero section dan ringkasan di halaman home')
@section('header_actions')
    <a class="btn btn-outline-secondary btn-sm" href="{{ route('home') }}" target="_blank">Lihat Publik</a>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form method="post" action="{{ route('admin.home.update') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Hero Title</label>
                        <input type="text" name="hero_title" class="form-control" value="{{ old('hero_title', $settings['hero_title']) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Hero Subtitle</label>
                        <input type="text" name="hero_subtitle" class="form-control" value="{{ old('hero_subtitle', $settings['hero_subtitle']) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Ringkasan Home (Tentang)</label>
                        <textarea name="home_about" class="form-control" rows="4" required>{{ old('home_about', $settings['home_about']) }}</textarea>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-success" type="submit"><i class="bi bi-save me-1"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
