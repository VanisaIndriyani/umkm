@extends('layouts.admin')

@section('title', 'Dashboard Admin - Promosi UMKM')
@section('header_title', 'Dashboard')
@section('header_subtitle', 'Ringkasan data UMKM & produk')

@section('content')
    <div class="row g-3">
        <div class="col-12 col-md-6 col-xl-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-secondary small">Total UMKM</div>
                        <div class="fs-3 fw-bold">{{ $stats['umkm_total'] }}</div>
                    </div>
                    <div class="icon-circle bg-success-subtle text-success"><i class="bi bi-shop"></i></div>
                </div>
                <div class="mt-3 small text-secondary">
                    Aktif: <span class="fw-semibold text-dark">{{ $stats['umkm_aktif'] }}</span>
                    · Nonaktif: <span class="fw-semibold text-dark">{{ $stats['umkm_nonaktif'] }}</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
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
        <div class="col-12 col-xl-4">
            <div class="stat-card h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-secondary small">Aksi Cepat</div>
                        <div class="fs-5 fw-semibold">Kelola konten publik</div>
                    </div>
                    <div class="icon-circle bg-success-subtle text-success"><i class="bi bi-lightning"></i></div>
                </div>
                <div class="mt-3 d-flex flex-wrap gap-2">
                    <a class="btn btn-success" href="{{ route('admin.home') }}">Kelola Home</a>
                    <a class="btn btn-outline-success" href="{{ route('admin.tentang') }}">Tentang</a>
                    <a class="btn btn-outline-success" href="{{ route('admin.kontak') }}">Kontak</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-1">
        <div class="col-12 col-xl-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <div>
                            <div class="fw-semibold">Tren Data (6 Bulan Terakhir)</div>
                            <div class="small text-secondary">Jumlah UMKM & produk yang masuk per bulan.</div>
                        </div>
                        <span class="badge text-bg-light border">Update otomatis</span>
                    </div>
                    <div class="chart-wrap">
                        <canvas id="chartTrend" height="120"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-6">
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <div class="fw-semibold mb-2">Status UMKM</div>
                            <div class="chart-wrap chart-wrap-sm">
                                <canvas id="chartUmkmStatus" height="170"></canvas>
                            </div>
                            <div class="d-flex justify-content-between small text-secondary mt-2">
                                <span>Aktif</span><span>Nonaktif</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <div class="fw-semibold mb-2">Status Produk</div>
                            <div class="chart-wrap chart-wrap-sm">
                                <canvas id="chartProdukStatus" height="170"></canvas>
                            </div>
                            <div class="d-flex justify-content-between small text-secondary mt-2">
                                <span>Aktif</span><span>Nonaktif</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mt-1">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="fw-semibold mb-1">Catatan</div>
                    <div class="text-secondary">
                        Admin dapat mengaktifkan/nonaktifkan UMKM dan produk. Data publik hanya menampilkan yang aktif.
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="fw-semibold mb-1">Akun Admin</div>
                    <div class="text-secondary">Email: admin@gmail.com · Password: password</div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        const dashboardCharts = @json($charts);

        const gridColor = 'rgba(0,0,0,.06)';
        const green = '#198754';
        const greenSoft = 'rgba(25,135,84,.18)';
        const gray = '#6c757d';

        const trendCtx = document.getElementById('chartTrend');
        if (trendCtx) {
            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: dashboardCharts.labels,
                    datasets: [
                        {
                            label: 'UMKM',
                            data: dashboardCharts.umkm_per_month,
                            borderColor: green,
                            backgroundColor: greenSoft,
                            fill: true,
                            tension: 0.35,
                            pointRadius: 3,
                            pointHoverRadius: 5
                        },
                        {
                            label: 'Produk',
                            data: dashboardCharts.produk_per_month,
                            borderColor: gray,
                            backgroundColor: 'rgba(108,117,125,.12)',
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

        const umkmStatusCtx = document.getElementById('chartUmkmStatus');
        if (umkmStatusCtx) {
            new Chart(umkmStatusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Aktif', 'Nonaktif'],
                    datasets: [{
                        data: dashboardCharts.umkm_status,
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

        const produkStatusCtx = document.getElementById('chartProdukStatus');
        if (produkStatusCtx) {
            new Chart(produkStatusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Aktif', 'Nonaktif'],
                    datasets: [{
                        data: dashboardCharts.produk_status,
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
