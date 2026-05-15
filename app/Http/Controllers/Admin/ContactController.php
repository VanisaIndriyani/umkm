<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $settings = [
            'contact_alamat' => SiteSetting::getValue('contact_alamat', '-'),
            'contact_email' => SiteSetting::getValue('contact_email', 'admin@gmail.com'),
            'contact_no_hp' => SiteSetting::getValue('contact_no_hp', '-'),
        ];

        return view('admin.kontak', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'contact_alamat' => ['nullable', 'string'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_no_hp' => ['nullable', 'string', 'max:30'],
        ]);

        SiteSetting::setValue('contact_alamat', $data['contact_alamat'] ?? null);
        SiteSetting::setValue('contact_email', $data['contact_email'] ?? null);
        SiteSetting::setValue('contact_no_hp', $data['contact_no_hp'] ?? null);

        return back()->with('success', 'Kontak berhasil disimpan.');
    }
}
