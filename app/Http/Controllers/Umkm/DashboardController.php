<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $umkm = Auth::user()->umkm;

        $stats = [
            'produk_total' => Product::query()->where('umkm_id', $umkm->id)->count(),
            'produk_aktif' => Product::query()->where('umkm_id', $umkm->id)->where('status', 'aktif')->count(),
            'produk_nonaktif' => Product::query()->where('umkm_id', $umkm->id)->where('status', 'nonaktif')->count(),
        ];

        $start = now()->subMonths(5)->startOfMonth();
        $monthKeys = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i)->format('Y-m'));
        $monthLabels = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i)->translatedFormat('M Y'));

        $produkPerMonth = $monthKeys->mapWithKeys(fn ($k) => [$k => 0])->all();

        Product::query()
            ->where('umkm_id', $umkm->id)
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
            'produk_per_month' => array_values($produkPerMonth),
            'produk_status' => [$stats['produk_aktif'], $stats['produk_nonaktif']],
        ];

        return view('umkm.dashboard', compact('umkm', 'stats', 'charts'));
    }
}
