<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FacilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Ruang Baca Utama',
                'description' => 'Area baca tenang berkapasitas 180 kursi dengan pencahayaan alami, pendingin ruangan, stopkontak di setiap meja, dan akses Wi-Fi berkecepatan tinggi.',
                'operating_hours' => 'Senin–Jumat, 08.00–17.00 WITA',
            ],
            [
                'name' => 'Ruang Diskusi Kelompok',
                'description' => 'Tersedia 6 ruang kedap suara berkapasitas 6–10 orang yang dilengkapi papan tulis kaca dan layar presentasi untuk keperluan kerja kelompok dan bimbingan.',
                'operating_hours' => 'Senin–Jumat, 08.30–16.30 WITA',
            ],
            [
                'name' => 'Laboratorium Komputer & E-Library',
                'description' => 'Menyediakan 30 unit komputer terhubung ke repositori institusi, jurnal ilmiah elektronik, dan perangkat lunak pendukung penelitian.',
                'operating_hours' => 'Senin–Jumat, 08.00–16.30 WITA',
            ],
            [
                'name' => 'Pojok Referensi & Jurnal',
                'description' => 'Koleksi ensiklopedia, kamus ilmiah, statistik nasional, serta jurnal tercetak nasional maupun internasional terakreditasi.',
                'operating_hours' => 'Senin–Jumat, 08.00–17.00 WITA',
            ],
            [
                'name' => 'Ruang Skripsi & Tesis',
                'description' => 'Area khusus penyimpanan koleksi karya akhir mahasiswa lintas angkatan beserta layanan penelusuran arsip digital kampus.',
                'operating_hours' => 'Senin–Jumat, 09.00–16.00 WITA',
            ],
            [
                'name' => 'Loker & Area Baca Santai',
                'description' => 'Fasilitas loker penitipan tas berbasis kartu anggota serta sudut baca santai dengan sofa untuk membaca majalah dan buku populer.',
                'operating_hours' => 'Senin–Sabtu, 08.00–17.00 WITA',
            ],
        ];

        foreach ($facilities as $facility) {
            $slug = Str::slug($facility['name']);

            Facility::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    ...$facility,
                    'slug' => $slug,
                    'image' => null,
                ]
            );
        }
    }
}
