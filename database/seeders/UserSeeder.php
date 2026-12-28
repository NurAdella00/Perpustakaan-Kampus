<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultPassword = Hash::make('password');

        User::query()->updateOrCreate(
            ['email' => 'admin@perpus.ac.id'],
            [
                'name' => 'Administrator Perpustakaan',
                'password' => $defaultPassword,
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'editor@perpus.ac.id'],
            [
                'name' => 'Editor Konten Perpustakaan',
                'password' => $defaultPassword,
                'role' => User::ROLE_EDITOR,
                'email_verified_at' => now(),
            ]
        );
    }
}
