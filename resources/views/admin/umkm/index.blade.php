@extends('layouts.admin')

@section('title', 'Data UMKM - Admin')
@section('header_title', 'Data UMKM')
@section('header_subtitle', 'Lihat data pelaku UMKM, aktifkan/nonaktifkan, atau hapus')
@section('header_actions')
    <a class="btn btn-outline-secondary btn-sm" href="{{ route('public.umkm') }}" target="_blank">Lihat Publik</a>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <form class="d-flex gap-2" method="get" action="{{ route('admin.umkm') }}">
                    <input type="text" class="form-control" name="q" value="{{ $q }}" placeholder="Cari UMKM...">
                    <button class="btn btn-success" type="submit"><i class="bi bi-search"></i></button>
                </form>
            </div>

            @if ($umkms->count() === 0)
                <div class="empty-state my-4">
                    <div class="fw-semibold">Data UMKM kosong.</div>
                    <div class="text-secondary">Belum ada pelaku UMKM yang mendaftar.</div>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle table-admin">
                        <thead class="table-light">
                            <tr>
                                <th>UMKM</th>
                                <th>Pemilik</th>
                                <th>Email</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($umkms as $umkm)
                                <tr>
                                    <td class="fw-semibold">{{ $umkm->nama_usaha }}</td>
                                    <td>{{ $umkm->nama_pemilik }}</td>
                                    <td>{{ $umkm->user?->email ?? '-' }}</td>
                                    <td>{{ $umkm->kategori ?? '-' }}</td>
                                    <td>
                                        @if ($umkm->status === 'aktif')
                                            <span class="badge text-bg-success">Aktif</span>
                                        @else
                                            <span class="badge text-bg-secondary">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex justify-content-end flex-wrap gap-2">
                                            <form method="post" action="{{ route('admin.umkm.toggle', $umkm->id) }}">
                                                @csrf
                                                <button class="btn btn-sm {{ $umkm->status === 'aktif' ? 'btn-outline-secondary' : 'btn-outline-success' }}" type="submit">
                                                    {{ $umkm->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                            <form method="post" action="{{ route('admin.umkm.destroy', $umkm->id) }}" onsubmit="return confirm('Hapus UMKM ini? Data user dan produk terkait akan ikut terhapus.')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $umkms->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
