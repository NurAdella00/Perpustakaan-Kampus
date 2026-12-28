<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookRequest;
use App\Models\Facility;
use App\Models\Post;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'books' => Book::query()->count(),
            'copies' => (int) Book::query()->sum('stock'),
            'posts' => Post::query()->count(),
            'published_posts' => Post::query()->published()->count(),
            'facilities' => Facility::query()->count(),
            'pending_requests' => BookRequest::query()->where('status', BookRequest::STATUS_PENDING)->count(),
            'total_requests' => BookRequest::query()->count(),
            'users' => User::query()->count(),
        ];

        $recentRequests = auth()->user()?->isAdmin()
            ? BookRequest::query()->latest()->take(5)->get()
            : collect();

        $recentBooks = Book::query()->latest()->take(5)->get();
        $recentPosts = Post::query()->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentRequests', 'recentBooks', 'recentPosts'));
    }
}
