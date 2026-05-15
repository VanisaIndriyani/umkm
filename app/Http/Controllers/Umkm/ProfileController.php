<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $umkm = Auth::user()->umkm;

        return view('umkm.profil', compact('umkm'));
    }

    public function update(Request $request)
    {
        $umkm = Auth::user()->umkm;

        $validated = $request->validate([
            'nama_usaha' => ['required', 'string', 'max:255'],
            'nama_pemilik' => ['required', 'string', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'deskripsi' => ['nullable', 'string'],
            'foto_usaha' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('foto_usaha')) {
            if ($umkm->foto_usaha) {
                Storage::disk('public')->delete($umkm->foto_usaha);
            }
            $validated['foto_usaha'] = $request->file('foto_usaha')->store('umkms', 'public');
        }

        $umkm->update($validated);

        return back()->with('success', 'Profil usaha berhasil diperbarui.');
    }
}
