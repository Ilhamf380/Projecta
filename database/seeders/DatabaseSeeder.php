<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\AlatBerat;
use App\Models\Pelanggan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seeder ini idempoten (aman dijalankan berulang kali), sehingga dapat
     * dipakai sebagai pre-deploy command di hosting tanpa menggandakan data.
     */
    public function run(): void
    {
        Admin::firstOrCreate(
            ['email' => 'admin@projekta.id'],
            [
                'nama_lengkap' => 'Admin PT Ariesta Pratama',
                'id_perusahaan' => 'PT-001',
                'no_whatsapp' => '081234567890',
                'password' => Hash::make('admin12345'),
                'status_verifikasi' => Admin::TERVERIFIKASI,
            ]
        );

        Pelanggan::firstOrCreate(
            ['email' => 'pelanggan@contoh.com'],
            [
                'nama_lengkap' => 'Bapak Sudirman',
                'no_whatsapp' => '081234567890',
                'perusahaan' => 'PT Sudirman Jaya',
                'alamat' => 'Palembang, Sumatera Selatan',
                'password' => Hash::make('pelanggan123'),
            ]
        );

        // Data contoh sesuai desain Figma PROJEKTA.
        $alat = [
            [
                'nama_alat' => 'Ekskavator PC200',
                'kategori' => 'Penggalian',
                'spesifikasi' => 'Kapasitas bucket 0,9 m3, tenaga mesin 148 HP, berbahan bakar diesel. Cocok untuk pekerjaan galian dan fondasi.',
                'harga_sewa_per_hari' => 1500000,
                'stok' => 2,
            ],
            [
                'nama_alat' => 'Bulldozer D85',
                'kategori' => 'Perataan',
                'spesifikasi' => 'Berat operasi 28 ton, lebar blade 4 m, tenaga mesin 240 HP. Cocok untuk perataan dan pembersihan lahan.',
                'harga_sewa_per_hari' => 2100000,
                'stok' => 1,
            ],
            [
                'nama_alat' => 'Crane 25 Ton',
                'kategori' => 'Pengangkatan',
                'spesifikasi' => 'Kapasitas angkat 25 ton, panjang boom 33 m. Cocok untuk pengangkatan material berat pada proyek konstruksi.',
                'harga_sewa_per_hari' => 3500000,
                'stok' => 3,
            ],
        ];

        foreach ($alat as $a) {
            AlatBerat::firstOrCreate(
                ['nama_alat' => $a['nama_alat']],
                $a + ['status_ketersediaan' => $a['stok'] > 0 ? 'Tersedia' : 'Tidak Tersedia']
            );
        }
    }
}
