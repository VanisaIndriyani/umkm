<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\Umkm;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        $aboutRingkas = SiteSetting::getValue('home_about', 'Promosi UMKM adalah platform untuk membantu UMKM mempromosikan produk dan usahanya secara online.');

        $umkms = Umkm::query()
            ->active()
            ->latest('id')
            ->take(6)
            ->get();

        $products = Product::query()
            ->active()
            ->whereHas('umkm', fn ($q) => $q->active())
            ->with('umkm')
            ->latest('id')
            ->take(8)
            ->get();

        return view('public.home', compact('aboutRingkas', 'umkms', 'products'));
    }

    public function umkm(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $umkms = Umkm::query()
            ->active()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_usaha', 'like', "%{$q}%")
                        ->orWhere('kategori', 'like', "%{$q}%")
                        ->orWhere('alamat', 'like', "%{$q}%");
                });
            })
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('public.umkm.index', compact('umkms', 'q'));
    }

    public function produk(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $products = Product::query()
            ->active()
            ->whereHas('umkm', fn ($uq) => $uq->active())
            ->with('umkm')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_produk', 'like', "%{$q}%")
                        ->orWhereHas('umkm', function ($u) use ($q) {
                            $u->where('nama_usaha', 'like', "%{$q}%")
                                ->orWhere('kategori', 'like', "%{$q}%");
                        });
                });
            })
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('public.produk.index', compact('products', 'q'));
    }

    public function detailProduk(int $id)
    {
        $product = Product::query()
            ->active()
            ->whereHas('umkm', fn ($q) => $q->active())
            ->with('umkm')
            ->findOrFail($id);

        return view('public.produk.show', compact('product'));
    }

    public function tentang()
    {
        $title = SiteSetting::getValue('about_title', 'Tentang Promosi UMKM');
        $content = SiteSetting::getValue('about_content', 'Platform Promosi UMKM berbasis web untuk membantu UMKM berkembang melalui promosi online.');

        return view('public.tentang', compact('title', 'content'));
    }

    public function kontak()
    {
        $contact = [
            'alamat' => SiteSetting::getValue('contact_alamat', '-'),
            'email' => SiteSetting::getValue('contact_email', 'admin@gmail.com'),
            'no_hp' => SiteSetting::getValue('contact_no_hp', '-'),
        ];

        return view('public.kontak', compact('contact'));
    }
}
