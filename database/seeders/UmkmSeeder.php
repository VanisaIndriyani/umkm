<?php

namespace Database\Seeders;

use App\Models\Umkm;
use App\Models\User;
use Illuminate\Database\Seeder;

class UmkmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $samples = [
            [
                'user' => ['name' => 'Budi Santoso', 'email' => 'umkm1@gmail.com'],
                'umkm' => [
                    'nama_usaha' => 'Kopi Hijau Nusantara',
                    'nama_pemilik' => 'Budi Santoso',
                    'kategori' => 'Kuliner',
                    'alamat' => 'Jl. Melati No. 10',
                    'no_hp' => '081234567890',
                    'deskripsi' => 'Kopi lokal pilihan dengan rasa seimbang dan aroma khas.',
                    'status' => 'aktif',
                ],
            ],
            [
                'user' => ['name' => 'Siti Aminah', 'email' => 'umkm2@gmail.com'],
                'umkm' => [
                    'nama_usaha' => 'Kerajinan Rotan Jaya',
                    'nama_pemilik' => 'Siti Aminah',
                    'kategori' => 'Kerajinan',
                    'alamat' => 'Jl. Kenanga No. 7',
                    'no_hp' => '082345678901',
                    'deskripsi' => 'Produk rotan handmade untuk dekorasi rumah dan kebutuhan harian.',
                    'status' => 'aktif',
                ],
            ],
            [
                'user' => ['name' => 'Andi Pratama', 'email' => 'umkm3@gmail.com'],
                'umkm' => [
                    'nama_usaha' => 'Batik Modern Lestari',
                    'nama_pemilik' => 'Andi Pratama',
                    'kategori' => 'Fashion',
                    'alamat' => 'Jl. Anggrek No. 21',
                    'no_hp' => '083456789012',
                    'deskripsi' => 'Batik modern dengan motif kekinian untuk segala acara.',
                    'status' => 'aktif',
                ],
            ],
            [
                'user' => ['name' => 'Rina Wulandari', 'email' => 'umkm4@gmail.com'],
                'umkm' => [
                    'nama_usaha' => 'Snack Sehat Ceria',
                    'nama_pemilik' => 'Rina Wulandari',
                    'kategori' => 'Kuliner',
                    'alamat' => 'Jl. Dahlia No. 3',
                    'no_hp' => '084567890123',
                    'deskripsi' => 'Camilan sehat tanpa pengawet, cocok untuk keluarga.',
                    'status' => 'aktif',
                ],
            ],
        ];

        foreach ($samples as $sample) {
            $user = User::query()->firstOrCreate(
                ['email' => $sample['user']['email']],
                [
                    'name' => $sample['user']['name'],
                    'password' => 'password',
                    'role' => 'umkm',
                ]
            );

            Umkm::query()->updateOrCreate(
                ['user_id' => $user->id],
                $sample['umkm']
            );
        }
    }
}
