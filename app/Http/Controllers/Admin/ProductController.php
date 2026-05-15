<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $products = Product::query()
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
            ->paginate(15)
            ->withQueryString();

        return view('admin.produk.index', compact('products', 'q'));
    }

    public function toggle(int $id)
    {
        $product = Product::query()->findOrFail($id);
        $product->status = $product->status === 'aktif' ? 'nonaktif' : 'aktif';
        $product->save();

        return back()->with('success', 'Status produk berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $product = Product::query()->findOrFail($id);
        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }
}
