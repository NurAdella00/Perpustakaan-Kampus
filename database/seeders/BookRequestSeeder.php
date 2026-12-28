<?php

namespace Database\Seeders;

use App\Models\BookRequest;
use Illuminate\Database\Seeder;

class BookRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $requests = [
            [
                'requester_name' => 'Alya Rahmadhani',
                'nim' => '230101042',
                'title' => 'Laravel: Up & Running (3rd Edition)',
                'author' => 'Matt Stauffer',
                'publisher' => 'O\'Reilly Media',
                'year' => 2023,
                'reason' => 'Dibutuhkan sebagai referensi praktikum Pemrograman Web Lanjut dan penyusunan tugas akhir.',
                'status' => BookRequest::STATUS_PENDING,
            ],
            [
                'requester_name' => 'Budi Santoso',
                'nim' => '220203019',
                'title' => 'Refactoring: Improving the Design of Existing Code',
                'author' => 'Martin Fowler',
                'publisher' => 'Addison-Wesley',
                'year' => 2018,
                'reason' => 'Sangat membantu untuk mata kuliah Rekayasa Perangkat Lunak dan Pemeliharaan Sistem.',
                'status' => BookRequest::STATUS_APPROVED,
            ],
            [
                'requester_name' => 'Citra Wulandari',
                'nim' => '240302008',
                'title' => 'Financial Accounting: IFRS Edition',
                'author' => 'Jerry J. Weygandt',
                'publisher' => 'Wiley',
                'year' => 2022,
                'reason' => 'Referensi perbandingan standar pelaporan keuangan internasional untuk seminar akuntansi.',
                'status' => BookRequest::STATUS_PENDING,
            ],
            [
                'requester_name' => 'Dr. Hendra Wijaya',
                'nim' => null,
                'title' => 'Software Architecture: The Hard Parts',
                'author' => 'Neal Ford, Mark Richards',
                'publisher' => 'O\'Reilly Media',
                'year' => 2021,
                'reason' => 'Usulan dosen pengampu mata kuliah Arsitektur Perangkat Lunak untuk bahan ajar semester genap.',
                'status' => BookRequest::STATUS_APPROVED,
            ],
            [
                'requester_name' => 'Dimas Pratama',
                'nim' => '210102077',
                'title' => 'Don\'t Make Me Think, Revisited',
                'author' => 'Steve Krug',
                'publisher' => 'New Riders',
                'year' => 2014,
                'reason' => 'Referensi pengujian usability dan desain antarmuka pengguna pada mata kuliah IMK.',
                'status' => BookRequest::STATUS_PENDING,
            ],
            [
                'requester_name' => 'Nadia Putri Lestari',
                'nim' => '220401031',
                'title' => 'Koleksi Novel Fiksi Populer Vol. 5',
                'author' => 'Anonim',
                'publisher' => 'Penerbit Umum',
                'year' => 2020,
                'reason' => 'Bacaan santai di area perpustakaan.',
                'status' => BookRequest::STATUS_REJECTED,
            ],
        ];

        foreach ($requests as $request) {
            BookRequest::query()->updateOrCreate(
                [
                    'requester_name' => $request['requester_name'],
                    'title' => $request['title'],
                ],
                $request
            );
        }
    }
}
