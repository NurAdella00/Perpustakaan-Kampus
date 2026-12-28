<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'Clean Code: A Handbook of Agile Software Craftsmanship',
                'author' => 'Robert C. Martin',
                'publisher' => 'Prentice Hall',
                'year' => 2008,
                'category' => 'Informatika',
                'isbn' => '978-0-13-235088-4',
                'stock' => 7,
                'description' => 'Panduan praktis menulis kode perangkat lunak yang bersih, mudah dibaca, teruji, dan mudah dipelihara untuk pengembang profesional maupun mahasiswa.',
            ],
            [
                'title' => 'Designing Data-Intensive Applications',
                'author' => 'Martin Kleppmann',
                'publisher' => 'O\'Reilly Media',
                'year' => 2017,
                'category' => 'Informatika',
                'isbn' => '978-1-4493-7332-0',
                'stock' => 5,
                'description' => 'Pembahasan mendalam mengenai arsitektur sistem data modern, replikasi, partisi, konsistensi, dan pemrosesan terdistribusi.',
            ],
            [
                'title' => 'Algoritma dan Pemrograman dalam Bahasa Pascal, C, dan C++',
                'author' => 'Rinaldi Munir',
                'publisher' => 'Informatika Bandung',
                'year' => 2021,
                'category' => 'Informatika',
                'isbn' => '978-623-7131-35-9',
                'stock' => 12,
                'description' => 'Buku ajar dasar algoritma dan pemrograman terstruktur yang dilengkapi studi kasus serta latihan soal untuk mahasiswa tingkat awal.',
            ],
            [
                'title' => 'Analisis dan Perancangan Sistem Informasi',
                'author' => 'Rosa A.S. & M. Shalahuddin',
                'publisher' => 'Informatika Bandung',
                'year' => 2019,
                'category' => 'Sistem Informasi',
                'isbn' => '978-602-6232-89-2',
                'stock' => 9,
                'description' => 'Referensi rekayasa perangkat lunak terstruktur dan berorientasi objek menggunakan notasi UML untuk pengembangan sistem informasi.',
            ],
            [
                'title' => 'Database System Concepts',
                'author' => 'Abraham Silberschatz, Henry F. Korth, S. Sudarshan',
                'publisher' => 'McGraw-Hill',
                'year' => 2020,
                'category' => 'Sistem Informasi',
                'isbn' => '978-0-07-802215-9',
                'stock' => 6,
                'description' => 'Konsep fundamental basis data relasional, normalisasi, transaksi, indexing, dan optimasi kueri.',
            ],
            [
                'title' => 'Manajemen Strategik: Konsep dan Kasus',
                'author' => 'Fred R. David & Forest R. David',
                'publisher' => 'Salemba Empat',
                'year' => 2022,
                'category' => 'Manajemen',
                'isbn' => '978-979-061-891-6',
                'stock' => 8,
                'description' => 'Membahas formulasi, implementasi, dan evaluasi strategi perusahaan dengan berbagai studi kasus terkini.',
            ],
            [
                'title' => 'Perilaku Organisasi',
                'author' => 'Stephen P. Robbins & Timothy A. Judge',
                'publisher' => 'Salemba Empat',
                'year' => 2021,
                'category' => 'Manajemen',
                'isbn' => '978-979-061-784-1',
                'stock' => 6,
                'description' => 'Kajian komprehensif dinamika individu, kelompok, kepemimpinan, komunikasi, dan budaya dalam organisasi modern.',
            ],
            [
                'title' => 'Pengantar Akuntansi Berbasis SAK Terbaru',
                'author' => 'Hery, S.E., M.Si.',
                'publisher' => 'Grasindo',
                'year' => 2023,
                'category' => 'Akuntansi',
                'isbn' => '978-602-052-841-3',
                'stock' => 10,
                'description' => 'Dasar-dasar siklus akuntansi, penyusunan laporan keuangan, serta penyesuaian standar akuntansi keuangan di Indonesia.',
            ],
            [
                'title' => 'Metode Penelitian Kuantitatif, Kualitatif, dan R&D',
                'author' => 'Sugiyono',
                'publisher' => 'Alfabeta',
                'year' => 2022,
                'category' => 'Referensi',
                'isbn' => '978-602-289-533-6',
                'stock' => 15,
                'description' => 'Panduan metodologi penelitian populer untuk penyusunan skripsi, tesis, dan karya ilmiah perguruan tinggi.',
            ],
            [
                'title' => 'Pengantar Ilmu Hukum',
                'author' => 'Peter Mahmud Marzuki',
                'publisher' => 'Kencana',
                'year' => 2020,
                'category' => 'Hukum',
                'isbn' => '978-602-422-171-3',
                'stock' => 4,
                'description' => 'Konsep dasar hukum, asas-asas hukum, sistem peradilan, serta sumber hukum nasional dan internasional.',
            ],
            [
                'title' => 'Kalkulus Edisi 9 Jilid 1',
                'author' => 'Dale Varberg, Edwin Purcell, Steve Rigdon',
                'publisher' => 'Erlangga',
                'year' => 2018,
                'category' => 'Sains & Matematika',
                'isbn' => '978-979-033-937-8',
                'stock' => 11,
                'description' => 'Materi limit, turunan, integral, dan aplikasi kalkulus untuk mahasiswa sains, teknik, dan informatika.',
            ],
            [
                'title' => 'Introduction to Statistical Learning',
                'author' => 'Gareth James, Daniela Witten, Trevor Hastie, Robert Tibshirani',
                'publisher' => 'Springer',
                'year' => 2023,
                'category' => 'Sains & Matematika',
                'isbn' => '978-3-031-38746-3',
                'stock' => 3,
                'description' => 'Pengantar pembelajaran statistik dan machine learning modern mencakup regresi, klasifikasi, resampling, dan deep learning.',
            ],
        ];

        foreach ($books as $book) {
            $slug = Str::slug($book['title']);

            Book::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    ...$book,
                    'slug' => $slug,
                    'cover_image' => null,
                ]
            );
        }
    }
}
