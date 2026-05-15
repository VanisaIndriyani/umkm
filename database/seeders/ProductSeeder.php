<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Umkm;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $umkms = Umkm::query()->get()->keyBy('nama_usaha');

        $items = [
            ['umkm' => 'Kopi Hijau Nusantara', 'nama_produk' => 'Kopi Arabika 250gr', 'harga' => 45000, 'deskripsi' => 'Biji kopi arabika, medium roast, aroma floral.', 'status' => 'aktif'],
            ['umkm' => 'Kopi Hijau Nusantara', 'nama_produk' => 'Kopi Robusta 250gr', 'harga' => 35000, 'deskripsi' => 'Robusta bold, cocok untuk kopi susu.', 'status' => 'aktif'],
            ['umkm' => 'Kerajinan Rotan Jaya', 'nama_produk' => 'Keranjang Rotan', 'harga' => 75000, 'deskripsi' => 'Keranjang rotan serbaguna, rapi dan kuat.', 'status' => 'aktif'],
            ['umkm' => 'Kerajinan Rotan Jaya', 'nama_produk' => 'Hampers Rotan', 'harga' => 120000, 'deskripsi' => 'Kemasan hampers rotan untuk hadiah.', 'status' => 'aktif'],
            ['umkm' => 'Batik Modern Lestari', 'nama_produk' => 'Kemeja Batik Modern', 'harga' => 175000, 'deskripsi' => 'Kemeja batik nyaman, motif modern.', 'status' => 'aktif'],
            ['umkm' => 'Batik Modern Lestari', 'nama_produk' => 'Dress Batik', 'harga' => 220000, 'deskripsi' => 'Dress batik elegan untuk acara formal.', 'status' => 'aktif'],
            ['umkm' => 'Snack Sehat Ceria', 'nama_produk' => 'Keripik Pisang', 'harga' => 25000, 'deskripsi' => 'Keripik renyah, rasa original.', 'status' => 'aktif'],
            ['umkm' => 'Snack Sehat Ceria', 'nama_produk' => 'Granola Mix', 'harga' => 40000, 'deskripsi' => 'Granola mix sehat untuk sarapan cepat.', 'status' => 'aktif'],
        ];

        foreach ($items as $item) {
            $umkm = $umkms->get($item['umkm']);
            if (! $umkm) {
                continue;
            }

            Product::query()->updateOrCreate(
                [
                    'umkm_id' => $umkm->id,
                    'nama_produk' => $item['nama_produk'],
                ],
                [
                    'harga' => $item['harga'],
                    'deskripsi' => $item['deskripsi'],
                    'foto_produk' => null,
                    'status' => $item['status'],
                ]
            );
        }
    }
}
