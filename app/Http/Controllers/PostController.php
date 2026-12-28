<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $type = (string) $request->string('type');
        $search = trim((string) $request->string('q'));

        $query = Post::query()->published();

        if (in_array($type, [Post::TYPE_BERITA, Post::TYPE_PENGUMUMAN], true)) {
            $query->where('type', $type);
        } else {
            $type = '';
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $like = '%'.$search.'%';
                $builder->where('title', 'like', $like)
                    ->orWhere('content', 'like', $like);
            });
        }

        $posts = $query->latest('published_at')->paginate(6)->withQueryString();

        $counts = [
            'all' => Post::query()->published()->count(),
            'berita' => Post::query()->published()->berita()->count(),
            'pengumuman' => Post::query()->published()->pengumuman()->count(),
        ];

        return view('posts.index', compact('posts', 'type', 'search', 'counts'));
    }

    public function show(Post $post): View
    {
        abort_if(
            $post->status !== Post::STATUS_PUBLISHED || $post->published_at === null,
            404
        );

        $relatedPosts = Post::query()
            ->published()
            ->whereKeyNot($post->id)
            ->orderByRaw('CASE WHEN type = ? THEN 0 ELSE 1 END', [$post->type])
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('posts.show', compact('post', 'relatedPosts'));
    }
}
