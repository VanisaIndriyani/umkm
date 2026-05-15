<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $settings = [
            'about_title' => SiteSetting::getValue('about_title', 'Tentang Promosi UMKM'),
            'about_content' => SiteSetting::getValue('about_content', 'Platform Promosi UMKM berbasis web untuk membantu UMKM berkembang melalui promosi online.'),
        ];

        return view('admin.tentang', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'about_title' => ['required', 'string', 'max:255'],
            'about_content' => ['required', 'string'],
        ]);

        SiteSetting::setValue('about_title', $data['about_title']);
        SiteSetting::setValue('about_content', $data['about_content']);

        return back()->with('success', 'Konten Tentang Kami berhasil disimpan.');
    }
}
