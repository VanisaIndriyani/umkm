<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Umkm;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'umkm_total' => Umkm::query()->count(),
            'umkm_aktif' => Umkm::query()->where('status', 'aktif')->count(),
            'umkm_nonaktif' => Umkm::query()->where('status', 'nonaktif')->count(),
            'produk_total' => Product::query()->count(),
            'produk_aktif' => Product::query()->where('status', 'aktif')->count(),
            'produk_nonaktif' => Product::query()->where('status', 'nonaktif')->count(),
        ];

        $start = now()->subMonths(5)->startOfMonth();
        $monthKeys = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i)->format('Y-m'));
        $monthLabels = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i)->translatedFormat('M Y'));

        $umkmPerMonth = $monthKeys->mapWithKeys(fn ($k) => [$k => 0])->all();
        $produkPerMonth = $monthKeys->mapWithKeys(fn ($k) => [$k => 0])->all();

        Umkm::query()
            ->where('created_at', '>=', $start)
            ->get(['created_at'])
            ->each(function ($row) use (&$umkmPerMonth) {
                $key = Carbon::parse($row->created_at)->format('Y-m');
                if (array_key_exists($key, $umkmPerMonth)) {
                    $umkmPerMonth[$key]++;
                }
            });

        Product::query()
            ->where('created_at', '>=', $start)
            ->get(['created_at'])
            ->each(function ($row) use (&$produkPerMonth) {
                $key = Carbon::parse($row->created_at)->format('Y-m');
                if (array_key_exists($key, $produkPerMonth)) {
                    $produkPerMonth[$key]++;
                }
            });

        $charts = [
            'labels' => $monthLabels->values()->all(),
            'umkm_per_month' => array_values($umkmPerMonth),
            'produk_per_month' => array_values($produkPerMonth),
            'umkm_status' => [$stats['umkm_aktif'], $stats['umkm_nonaktif']],
            'produk_status' => [$stats['produk_aktif'], $stats['produk_nonaktif']],
        ];

        return view('admin.dashboard', compact('stats', 'charts'));
    }
}
