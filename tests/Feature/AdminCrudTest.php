<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookRequest;
use App\Models\Facility;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);
    }

    public function test_admin_can_crud_books_with_cover_upload(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        $cover = UploadedFile::fake()->image('cover.jpg');

        $this->post('/admin/books', [
            'title' => 'Arsitektur Komputer Modern',
            'author' => 'Andrew Tanenbaum',
            'publisher' => 'Pearson',
            'year' => 2023,
            'category' => 'Informatika',
            'isbn' => '978-0-13-000-001-9',
            'stock' => 4,
            'cover_image' => $cover,
            'description' => 'Pembahasan arsitektur sistem komputer.',
        ])->assertRedirect(route('admin.books.index'));

        $book = Book::query()->where('isbn', '978-0-13-000-001-9')->firstOrFail();
        $this->assertSame('arsitektur-komputer-modern', $book->slug);
        Storage::disk('public')->assertExists($book->cover_image);

        $this->put('/admin/books/'.$book->slug, [
            'title' => 'Arsitektur Komputer Modern Edisi 2',
            'author' => 'Andrew Tanenbaum',
            'publisher' => 'Pearson',
            'year' => 2024,
            'category' => 'Informatika',
            'isbn' => '978-0-13-000-001-9',
            'stock' => 8,
            'description' => 'Edisi revisi terbaru.',
        ])->assertRedirect(route('admin.books.index'));

        $book->refresh();
        $this->assertSame(8, $book->stock);

        $this->delete('/admin/books/'.$book->slug)
            ->assertRedirect(route('admin.books.index'));

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_admin_can_crud_posts_and_facilities(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        $this->post('/admin/posts', [
            'type' => Post::TYPE_BERITA,
            'title' => 'Seminar Literasi Digital 2026',
            'content' => 'Konten seminar literasi digital.',
            'status' => Post::STATUS_PUBLISHED,
            'thumbnail' => UploadedFile::fake()->image('thumb.png'),
        ])->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->where('slug', 'seminar-literasi-digital-2026')->firstOrFail();
        $this->assertNotNull($post->published_at);
        Storage::disk('public')->assertExists($post->thumbnail);

        $this->delete('/admin/posts/'.$post->slug)
            ->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);

        $this->post('/admin/facilities', [
            'name' => 'Ruang Audio Visual',
            'description' => 'Ruang pemutaran materi edukasi.',
            'operating_hours' => 'Senin–Jumat, 09.00–16.00 WITA',
            'image' => UploadedFile::fake()->image('facility.webp'),
        ])->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::query()->where('slug', 'ruang-audio-visual')->firstOrFail();
        Storage::disk('public')->assertExists($facility->image);

        $this->delete('/admin/facilities/'.$facility->slug)
            ->assertRedirect(route('admin.facilities.index'));
        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
    }

    public function test_admin_can_update_book_request_status_and_manage_users(): void
    {
        $this->actingAs($this->admin);

        $bookRequest = BookRequest::query()->create([
            'requester_name' => 'Raka Pratama',
            'nim' => '230101012',
            'title' => 'Clean Architecture',
            'author' => 'Robert C. Martin',
            'reason' => 'Referensi tugas akhir.',
            'status' => BookRequest::STATUS_PENDING,
        ]);

        $this->patch('/admin/book-requests/'.$bookRequest->id.'/status', [
            'status' => BookRequest::STATUS_APPROVED,
        ])->assertSessionHas('success');

        $this->assertSame(BookRequest::STATUS_APPROVED, $bookRequest->fresh()->status);

        $this->delete('/admin/book-requests/'.$bookRequest->id)
            ->assertRedirect(route('admin.book-requests.index'));
        $this->assertDatabaseMissing('book_requests', ['id' => $bookRequest->id]);

        $this->post('/admin/users', [
            'name' => 'Editor Baru',
            'email' => 'editor.baru@perpus.ac.id',
            'role' => User::ROLE_EDITOR,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('admin.users.index'));

        $newUser = User::query()->where('email', 'editor.baru@perpus.ac.id')->firstOrFail();

        $this->delete('/admin/users/'.$this->admin->id)
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);

        $this->delete('/admin/users/'.$newUser->id)
            ->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $newUser->id]);
    }
}
