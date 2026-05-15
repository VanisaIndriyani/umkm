<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\Request;

class UmkmController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $umkms = Umkm::query()
            ->with('user')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_usaha', 'like', "%{$q}%")
                        ->orWhere('nama_pemilik', 'like', "%{$q}%")
                        ->orWhere('kategori', 'like', "%{$q}%")
                        ->orWhere('alamat', 'like', "%{$q}%");
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.umkm.index', compact('umkms', 'q'));
    }

    public function toggle(int $id)
    {
        $umkm = Umkm::query()->with('user')->findOrFail($id);
        $umkm->status = $umkm->status === 'aktif' ? 'nonaktif' : 'aktif';
        $umkm->save();

        return back()->with('success', 'Status UMKM berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $umkm = Umkm::query()->with('user')->findOrFail($id);
        $user = $umkm->user;

        if ($user) {
            $user->delete();
        } else {
            $umkm->delete();
        }

        return back()->with('success', 'Data UMKM berhasil dihapus.');
    }
}
