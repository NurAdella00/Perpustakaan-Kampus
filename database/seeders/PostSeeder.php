<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = [
            [
                'type' => Post::TYPE_BERITA,
                'title' => 'Perpustakaan Kampus Luncurkan Layanan Katalog Digital Terbaru',
                'content' => 'Perpustakaan Kampus resmi meluncurkan portal katalog digital terbaru yang memudahkan mahasiswa, dosen, dan peneliti dalam menelusuri ketersediaan koleksi buku secara real-time. Fitur pencarian cepat, filter kategori, serta formulir usulan pengadaan buku kini dapat diakses langsung melalui perangkat desktop maupun smartphone.',
                'published_at' => now()->subDays(2),
                'status' => Post::STATUS_PUBLISHED,
            ],
            [
                'type' => Post::TYPE_BERITA,
                'title' => 'Workshop Sitasi Ilmiah dan Manajemen Referensi Bersama Mendeley',
                'content' => 'Dalam rangka meningkatkan kualitas penulisan skripsi dan jurnal ilmiah, Perpustakaan Kampus menyelenggarakan workshop manajemen referensi menggunakan Mendeley dan Zotero. Kegiatan diikuti lebih dari 120 mahasiswa lintas program studi di Laboratorium Komputer lantai 2.',
                'published_at' => now()->subDays(7),
                'status' => Post::STATUS_PUBLISHED,
            ],
            [
                'type' => Post::TYPE_BERITA,
                'title' => 'Penambahan 350 Judul Koleksi Buku Baru Semester Genap',
                'content' => 'Berdasarkan hasil rekapitulasi usulan mahasiswa dan dosen sepanjang tahun lalu, Perpustakaan Kampus telah menerima 350 judul buku baru dari bidang Informatika, Sistem Informasi, Manajemen, Akuntansi, Hukum, serta Sains Terapan. Seluruh koleksi sudah dapat dipinjam di rak utama lantai 1.',
                'published_at' => now()->subDays(14),
                'status' => Post::STATUS_PUBLISHED,
            ],
            [
                'type' => Post::TYPE_PENGUMUMAN,
                'title' => 'Perpanjangan Jam Operasional Perpustakaan Selama Pekan Ujian',
                'content' => 'Sehubungan dengan pelaksanaan Ujian Akhir Semester (UAS), jam layanan Perpustakaan Kampus diperpanjang hingga pukul 20.00 WITA pada hari Senin sampai Jumat. Mahasiswa diharapkan membawa Kartu Tanda Mahasiswa (KTM) aktif saat berkunjung.',
                'published_at' => now()->subDay(),
                'status' => Post::STATUS_PUBLISHED,
            ],
            [
                'type' => Post::TYPE_PENGUMUMAN,
                'title' => 'Batas Akhir Pengajuan Usulan Pengadaan Buku Periode Kuartal I',
                'content' => 'Bagi mahasiswa dan dosen yang ingin mengajukan usulan buku baru untuk periode pengadaan kuartal pertama, formulir usulan dapat diisi melalui menu Usulan Buku paling lambat tanggal 31 Januari mendatang.',
                'published_at' => now()->subDays(5),
                'status' => Post::STATUS_PUBLISHED,
            ],
            [
                'type' => Post::TYPE_PENGUMUMAN,
                'title' => 'Pemeliharaan Rutin Sistem Komputer E-Library Akhir Pekan',
                'content' => 'Diberitahukan kepada seluruh pemustaka bahwa akan dilakukan pemeliharaan rutin pada perangkat komputer di area E-Library akhir pekan ini. Layanan ruang baca dan peminjaman fisik tetap beroperasi normal.',
                'published_at' => null,
                'status' => Post::STATUS_DRAFT,
            ],
        ];

        foreach ($posts as $post) {
            $slug = Str::slug($post['title']);

            Post::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    ...$post,
                    'slug' => $slug,
                    'thumbnail' => null,
                ]
            );
        }
    }
}
