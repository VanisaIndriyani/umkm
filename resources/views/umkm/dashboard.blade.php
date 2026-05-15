@extends('layouts.umkm')

@section('title', 'Dashboard UMKM - Promosi UMKM')
@section('header_title', 'Dashboard')
@section('header_subtitle', 'Ringkasan produk dan profil usaha')
@section('header_actions')
    <a href="{{ route('public.umkm') }}" target="_blank" class="btn btn-outline-secondary btn-sm">Lihat Publik</a>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12 col-xl-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between gap-2">
                        <div>
                            <div class="fw-semibold fs-5">{{ $umkm->nama_usaha }}</div>
                            <div class="text-secondary">{{ $umkm->kategori ?? 'Kategori belum diisi' }}</div>
                        </div>
                        <div>
                            @if ($umkm->status === 'aktif')
                                <span class="badge text-bg-success">Aktif</span>
                            @else
                                <span class="badge text-bg-secondary">Nonaktif</span>
                            @endif
                        </div>
                    </div>
                    <div class="mt-3 text-secondary">
                        <div class="d-flex gap-2"><i class="bi bi-person"></i><span>{{ $umkm->nama_pemilik }}</span></div>
                        <div class="d-flex gap-2 mt-1"><i class="bi bi-geo-alt"></i><span>{{ $umkm->alamat ?? '-' }}</span></div>
                        <div class="d-flex gap-2 mt-1"><i class="bi bi-telephone"></i><span>{{ $umkm->no_hp ?? '-' }}</span></div>
                    </div>
                    <div class="mt-3 d-flex flex-wrap gap-2">
                        <a href="{{ route('umkm.profil') }}" class="btn btn-outline-success"><i class="bi bi-building me-1"></i>Edit Profil Usaha</a>
                        <a href="{{ route('umkm.produk.create') }}" class="btn btn-success"><i class="bi bi-plus-circle me-1"></i>Tambah Produk</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-5">
            <div class="row g-3">
                <div class="col-12">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="text-secondary small">Total Produk</div>
                                <div class="fs-3 fw-bold">{{ $stats['produk_total'] }}</div>
                            </div>
                            <div class="icon-circle bg-success-subtle text-success"><i class="bi bi-bag"></i></div>
                        </div>
                        <div class="mt-3 small text-secondary">
                            Aktif: <span class="fw-semibold text-dark">{{ $stats['produk_aktif'] }}</span>
                            · Nonaktif: <span class="fw-semibold text-dark">{{ $stats['produk_nonaktif'] }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="fw-semibold mb-1">Tips</div>
                            <div class="text-secondary">
                                Gunakan foto produk yang jelas, isi deskripsi singkat, dan pastikan harga sesuai agar tampil profesional.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-1">
        <div class="col-12 col-xl-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <div>
                            <div class="fw-semibold">Tren Produk (6 Bulan Terakhir)</div>
                            <div class="small text-secondary">Jumlah produk yang Anda unggah per bulan.</div>
                        </div>
                        <span class="badge text-bg-light border">Update otomatis</span>
                    </div>
                    <div class="chart-wrap">
                        <canvas id="chartProdukTrend" height="120"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="fw-semibold mb-2">Status Produk</div>
                    <div class="chart-wrap chart-wrap-sm">
                        <canvas id="chartProdukStatusUmkm" height="170"></canvas>
                    </div>
                    <div class="d-flex justify-content-between small text-secondary mt-2">
                        <span>Aktif</span><span>Nonaktif</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        const umkmCharts = @json($charts);

        const gridColor = 'rgba(0,0,0,.06)';
        const green = '#198754';
        const greenSoft = 'rgba(25,135,84,.18)';
        const gray = '#6c757d';

        const trendCtx = document.getElementById('chartProdukTrend');
        if (trendCtx) {
            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: umkmCharts.labels,
                    datasets: [
                        {
                            label: 'Produk',
                            data: umkmCharts.produk_per_month,
                            borderColor: green,
                            backgroundColor: greenSoft,
                            fill: true,
                            tension: 0.35,
                            pointRadius: 3,
                            pointHoverRadius: 5
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: { mode: 'index', intersect: false }
                    },
                    interaction: { mode: 'index', intersect: false },
                    scales: {
                        x: { grid: { display: false } },
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: gridColor } }
                    }
                }
            });
        }

        const statusCtx = document.getElementById('chartProdukStatusUmkm');
        if (statusCtx) {
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Aktif', 'Nonaktif'],
                    datasets: [{
                        data: umkmCharts.produk_status,
                        backgroundColor: [green, 'rgba(108,117,125,.35)'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    cutout: '68%'
                }
            });
        }
    </script>
@endsection
