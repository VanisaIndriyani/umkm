@extends('layouts.admin')

@section('title', 'Kelola Kontak - Admin')
@section('header_title', 'Kelola Kontak')
@section('header_subtitle', 'Atur informasi kontak yang tampil di publik')
@section('header_actions')
    <a class="btn btn-outline-secondary btn-sm" href="{{ route('public.kontak') }}" target="_blank">Lihat Publik</a>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form method="post" action="{{ route('admin.kontak.update') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email', $settings['contact_email']) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">No. HP</label>
                        <input type="text" name="contact_no_hp" class="form-control" value="{{ old('contact_no_hp', $settings['contact_no_hp']) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alamat</label>
                        <textarea name="contact_alamat" class="form-control" rows="3">{{ old('contact_alamat', $settings['contact_alamat']) }}</textarea>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-success" type="submit"><i class="bi bi-save me-1"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
