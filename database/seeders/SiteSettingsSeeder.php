<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaults = [
            'hero_title' => 'Promosi UMKM',
            'hero_subtitle' => 'Temukan UMKM dan produk terbaik di sekitar Anda.',
            'home_about' => 'Promosi UMKM adalah platform promosi berbasis web yang membantu pelaku UMKM menampilkan profil usaha dan produk secara profesional.',
            'about_title' => 'Tentang Promosi UMKM',
            'about_content' => "Promosi UMKM adalah Sistem Informasi Promosi UMKM Berbasis Web.\n\nTujuan:\n- Membantu UMKM memperluas jangkauan promosi\n- Memudahkan pengguna menemukan UMKM dan produk\n- Menyajikan tampilan modern dan responsif\n\nFitur utama:\n- Admin mengelola konten dan status UMKM/produk\n- Pelaku UMKM mengelola profil dan produk\n- Pengguna melihat informasi tanpa perlu login",
            'contact_email' => 'admin@gmail.com',
            'contact_no_hp' => '08xxxxxxxxxx',
            'contact_alamat' => 'Indonesia',
        ];

        foreach ($defaults as $key => $value) {
            SiteSetting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
