<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Facility;
use App\Models\Post;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'titles' => Book::query()->count(),
            'copies' => (int) Book::query()->sum('stock'),
            'categories' => Book::query()->distinct('category')->count('category'),
            'facilities' => Facility::query()->count(),
        ];

        $latestBooks = Book::query()
            ->latest()
            ->take(6)
            ->get();

        $latestNews = Post::query()
            ->published()
            ->berita()
            ->latest('published_at')
            ->take(3)
            ->get();

        $announcements = Post::query()
            ->published()
            ->pengumuman()
            ->latest('published_at')
            ->take(3)
            ->get();

        $facilities = Facility::query()
            ->orderBy('id')
            ->take(4)
            ->get();

        $studyPrograms = [
            ['name' => 'Teknik Informatika', 'faculty' => 'Fakultas Ilmu Komputer', 'level' => 'S1'],
            ['name' => 'Sistem Informasi', 'faculty' => 'Fakultas Ilmu Komputer', 'level' => 'S1'],
            ['name' => 'Manajemen', 'faculty' => 'Fakultas Ekonomi & Bisnis', 'level' => 'S1'],
            ['name' => 'Akuntansi', 'faculty' => 'Fakultas Ekonomi & Bisnis', 'level' => 'S1'],
            ['name' => 'Ilmu Hukum', 'faculty' => 'Fakultas Hukum', 'level' => 'S1'],
            ['name' => 'Pendidikan Matematika', 'faculty' => 'Fakultas Sains & Pendidikan', 'level' => 'S1'],
        ];

        return view('home', compact(
            'stats',
            'latestBooks',
            'latestNews',
            'announcements',
            'facilities',
            'studyPrograms',
        ));
    }
}
