<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $umkm = Auth::user()->umkm;

        $products = Product::query()
            ->where('umkm_id', $umkm->id)
            ->latest('id')
            ->paginate(12);

        return view('umkm.produk.index', compact('umkm', 'products'));
    }

    public function create()
    {
        $umkm = Auth::user()->umkm;

        return view('umkm.produk.create', compact('umkm'));
    }

    public function store(Request $request)
    {
        $umkm = Auth::user()->umkm;

        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'harga' => ['required'],
            'deskripsi' => ['nullable', 'string'],
            'foto_produk' => ['required', 'image', 'max:2048'],
        ]);

        $harga = preg_replace('/\D/', '', (string) $validated['harga']);
        $harga = $harga === '' ? 0 : (int) $harga;

        $fotoPath = $request->file('foto_produk')->store('products', 'public');

        Product::query()->create([
            'umkm_id' => $umkm->id,
            'nama_produk' => $validated['nama_produk'],
            'harga' => $harga,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'foto_produk' => $fotoPath,
            'status' => 'aktif',
        ]);

        return redirect()->route('umkm.produk')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $umkm = Auth::user()->umkm;

        $product = Product::query()
            ->where('umkm_id', $umkm->id)
            ->findOrFail($id);

        return view('umkm.produk.edit', compact('umkm', 'product'));
    }

    public function update(Request $request, int $id)
    {
        $umkm = Auth::user()->umkm;

        $product = Product::query()
            ->where('umkm_id', $umkm->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'harga' => ['required'],
            'deskripsi' => ['nullable', 'string'],
            'foto_produk' => ['nullable', 'image', 'max:2048'],
        ]);

        $harga = preg_replace('/\D/', '', (string) $validated['harga']);
        $harga = $harga === '' ? 0 : (int) $harga;

        $updateData = [
            'nama_produk' => $validated['nama_produk'],
            'harga' => $harga,
            'deskripsi' => $validated['deskripsi'] ?? null,
        ];

        if ($request->hasFile('foto_produk')) {
            if ($product->foto_produk) {
                Storage::disk('public')->delete($product->foto_produk);
            }
            $updateData['foto_produk'] = $request->file('foto_produk')->store('products', 'public');
        }

        $product->update($updateData);

        return redirect()->route('umkm.produk')->with('success', 'Produk berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $umkm = Auth::user()->umkm;

        $product = Product::query()
            ->where('umkm_id', $umkm->id)
            ->findOrFail($id);

        if ($product->foto_produk) {
            Storage::disk('public')->delete($product->foto_produk);
        }

        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }
}
