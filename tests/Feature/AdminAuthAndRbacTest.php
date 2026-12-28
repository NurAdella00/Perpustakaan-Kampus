<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/books')->assertRedirect(route('admin.login'));
        $this->get('/admin/users')->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_access_all_modules_and_logout(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@perpus.ac.id',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
        ]);

        $this->post('/admin/login', [
            'email' => 'admin@perpus.ac.id',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post('/admin/login', [
            'email' => 'admin@perpus.ac.id',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->get('/admin')->assertOk();
        $this->get('/admin/books')->assertOk();
        $this->get('/admin/posts')->assertOk();
        $this->get('/admin/facilities')->assertOk();
        $this->get('/admin/book-requests')->assertOk();
        $this->get('/admin/users')->assertOk();

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_editor_can_manage_content_but_gets_403_on_users_and_book_requests(): void
    {
        $editor = User::factory()->create([
            'email' => 'editor@perpus.ac.id',
            'password' => Hash::make('password'),
            'role' => User::ROLE_EDITOR,
        ]);

        $this->actingAs($editor);

        $this->get('/admin')->assertOk();
        $this->get('/admin/books')->assertOk();
        $this->get('/admin/posts')->assertOk();
        $this->get('/admin/facilities')->assertOk();

        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/users/create')->assertForbidden();
        $this->post('/admin/users', [
            'name' => 'Hacker',
            'email' => 'hacker@example.com',
            'role' => User::ROLE_ADMIN,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertForbidden();

        $this->get('/admin/book-requests')->assertForbidden();
    }
}
