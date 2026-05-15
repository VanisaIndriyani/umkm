@extends('layouts.admin')

@section('title', 'Produk - Admin')
@section('header_title', 'Produk')
@section('header_subtitle', 'Kelola status produk dan pantau data produk UMKM')
@section('header_actions')
    <a class="btn btn-outline-secondary btn-sm" href="{{ route('public.produk') }}" target="_blank">Lihat Publik</a>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <form class="d-flex gap-2" method="get" action="{{ route('admin.produk') }}">
                    <input type="text" class="form-control" name="q" value="{{ $q }}" placeholder="Cari produk / UMKM...">
                    <button class="btn btn-success" type="submit"><i class="bi bi-search"></i></button>
                </form>
            </div>

            @if ($products->count() === 0)
                <div class="empty-state my-4">
                    <div class="fw-semibold">Data produk kosong.</div>
                    <div class="text-secondary">Belum ada produk yang diunggah.</div>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle table-admin">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th>UMKM</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                <tr>
                                    <td class="fw-semibold">{{ $product->nama_produk }}</td>
                                    <td>{{ $product->umkm?->nama_usaha ?? '-' }}</td>
                                    <td>Rp {{ number_format((int) $product->harga, 0, ',', '.') }}</td>
                                    <td>
                                        @if ($product->status === 'aktif')
                                            <span class="badge text-bg-success">Aktif</span>
                                        @else
                                            <span class="badge text-bg-secondary">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex justify-content-end flex-wrap gap-2">
                                            <form method="post" action="{{ route('admin.produk.toggle', $product->id) }}">
                                                @csrf
                                                <button class="btn btn-sm {{ $product->status === 'aktif' ? 'btn-outline-secondary' : 'btn-outline-success' }}" type="submit">
                                                    {{ $product->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                            <a class="btn btn-sm btn-outline-success" href="{{ route('public.produk.show', $product->id) }}" target="_blank">Detail</a>
                                            <form method="post" action="{{ route('admin.produk.destroy', $product->id) }}" onsubmit="return confirm('Hapus produk ini?')">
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
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
