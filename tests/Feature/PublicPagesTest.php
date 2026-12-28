<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookRequest;
use App\Models\Facility;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_return_ok_and_show_database_records(): void
    {
        $book = Book::query()->create([
            'title' => 'Pengantar Rekayasa Perangkat Lunak',
            'slug' => 'pengantar-rekayasa-perangkat-lunak',
            'author' => 'Budi Raharjo',
            'publisher' => 'Informatika',
            'year' => 2024,
            'category' => 'Informatika',
            'isbn' => '978-623-000-001-1',
            'stock' => 5,
            'description' => 'Buku pengantar rekayasa perangkat lunak modern.',
        ]);

        $publishedPost = Post::query()->create([
            'type' => Post::TYPE_BERITA,
            'title' => 'Peluncuran Layanan Perpustakaan Digital',
            'slug' => 'peluncuran-layanan-perpustakaan-digital',
            'content' => 'Isi berita peluncuran perpustakaan digital.',
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now()->subDay(),
        ]);

        $draftPost = Post::query()->create([
            'type' => Post::TYPE_PENGUMUMAN,
            'title' => 'Draft Pengumuman Internal',
            'slug' => 'draft-pengumuman-internal',
            'content' => 'Belum boleh tampil ke publik.',
            'status' => Post::STATUS_DRAFT,
            'published_at' => null,
        ]);

        Facility::query()->create([
            'name' => 'Ruang Baca Utama',
            'slug' => 'ruang-baca-utama',
            'description' => 'Area baca tenang dengan Wi-Fi.',
            'operating_hours' => 'Senin–Jumat, 08.00–17.00 WITA',
        ]);

        $this->get('/')->assertOk()->assertSee($book->title)->assertSee($publishedPost->title);
        $this->get('/katalog')->assertOk()->assertSee($book->title);
        $this->get('/katalog?q=Rekayasa&category=Informatika')->assertOk()->assertSee($book->title);
        $this->get('/katalog/'.$book->slug)->assertOk()->assertSee($book->isbn);
        $this->get('/usulan-buku')->assertOk();
        $this->get('/berita')->assertOk()->assertSee($publishedPost->title)->assertDontSee($draftPost->title);
        $this->get('/berita/'.$publishedPost->slug)->assertOk()->assertSee($publishedPost->title);
        $this->get('/berita/'.$draftPost->slug)->assertNotFound();
        $this->get('/fasilitas')->assertOk()->assertSee('Ruang Baca Utama');
    }

    public function test_student_can_submit_book_request_and_validation_works(): void
    {
        $this->post('/usulan-buku', [])
            ->assertSessionHasErrors(['requester_name', 'title', 'author', 'reason']);

        $response = $this->post('/usulan-buku', [
            'requester_name' => 'Siti Aminah',
            'nim' => '230101099',
            'title' => 'Laravel in Action',
            'author' => 'Taylor Otwell',
            'publisher' => 'Manning',
            'year' => 2025,
            'reason' => 'Sangat dibutuhkan untuk praktikum pemrograman web.',
        ]);

        $response->assertRedirect(route('book-requests.create'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('book_requests', [
            'requester_name' => 'Siti Aminah',
            'nim' => '230101099',
            'title' => 'Laravel in Action',
            'status' => BookRequest::STATUS_PENDING,
        ]);
    }
}
