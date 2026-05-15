@extends('layouts.public')

@section('title', 'Data UMKM - Promosi UMKM')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
            <div>
                <div class="fw-semibold fs-4">Data UMKM</div>
                <div class="text-secondary">Daftar UMKM yang tampil di publik (status aktif).</div>
            </div>
            <form class="d-flex gap-2" method="get" action="{{ route('public.umkm') }}">
                <input type="text" class="form-control" name="q" value="{{ $q }}" placeholder="Cari UMKM / kategori...">
                <button class="btn btn-success" type="submit"><i class="bi bi-search"></i></button>
            </form>
        </div>

        @if ($umkms->count() === 0)
            <div class="empty-state">
                <div class="fw-semibold">Tidak ada UMKM ditemukan.</div>
                <div class="text-secondary">Coba ubah kata kunci pencarian.</div>
            </div>
        @else
            <div class="row g-3">
                @foreach ($umkms as $umkm)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card card-hover h-100">
                            <div class="ratio ratio-16x9 bg-light">
                                <img class="object-fit-cover w-100 h-100" src="{{ $umkm->foto_usaha ? asset('storage/'.$umkm->foto_usaha) : 'https://placehold.co/800x450?text=UMKM' }}" alt="{{ $umkm->nama_usaha }}">
                            </div>
                            <div class="card-body">
                                <div class="d-flex align-items-start justify-content-between gap-2">
                                    <div>
                                        <div class="fw-semibold">{{ $umkm->nama_usaha }}</div>
                                        <div class="text-secondary small">{{ $umkm->nama_pemilik }}</div>
                                    </div>
                                    @if ($umkm->kategori)
                                        <span class="badge text-bg-success-subtle text-success-emphasis">{{ $umkm->kategori }}</span>
                                    @endif
                                </div>
                                <div class="mt-2 text-secondary small">
                                    <div class="d-flex align-items-center gap-2"><i class="bi bi-geo-alt"></i><span class="line-clamp-2">{{ $umkm->alamat ?? '-' }}</span></div>
                                    <div class="d-flex align-items-center gap-2 mt-1"><i class="bi bi-telephone"></i><span>{{ $umkm->no_hp ?? '-' }}</span></div>
                                </div>
                                @if ($umkm->deskripsi)
                                    <div class="mt-2 text-secondary small line-clamp-2">{{ $umkm->deskripsi }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $umkms->links() }}
            </div>
        @endif
    </div>
@endsection
