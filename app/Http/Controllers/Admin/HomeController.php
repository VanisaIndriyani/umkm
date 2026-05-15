<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $settings = [
            'hero_title' => SiteSetting::getValue('hero_title', 'Promosi UMKM'),
            'hero_subtitle' => SiteSetting::getValue('hero_subtitle', 'Temukan UMKM dan produk terbaik di sekitar Anda.'),
            'home_about' => SiteSetting::getValue('home_about', 'Platform promosi UMKM berbasis web untuk membantu usaha berkembang.'),
        ];

        return view('admin.home', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_subtitle' => ['required', 'string', 'max:255'],
            'home_about' => ['required', 'string'],
        ]);

        SiteSetting::setValue('hero_title', $data['hero_title']);
        SiteSetting::setValue('hero_subtitle', $data['hero_subtitle']);
        SiteSetting::setValue('home_about', $data['home_about']);

        return back()->with('success', 'Pengaturan Home berhasil disimpan.');
    }
}
