<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $type = (string) $request->string('type');
        $status = (string) $request->string('status');

        $query = Post::query();

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where('title', 'like', $like);
        }

        if (in_array($type, [Post::TYPE_BERITA, Post::TYPE_PENGUMUMAN], true)) {
            $query->where('type', $type);
        }

        if (in_array($status, [Post::STATUS_DRAFT, Post::STATUS_PUBLISHED], true)) {
            $query->where('status', $status);
        }

        $posts = $query->latest()->paginate(10)->withQueryString();

        return view('admin.posts.index', compact('posts', 'search', 'type', 'status'));
    }

    public function create(): View
    {
        return view('admin.posts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in([Post::TYPE_BERITA, Post::TYPE_PENGUMUMAN])],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'status' => ['required', Rule::in([Post::STATUS_DRAFT, Post::STATUS_PUBLISHED])],
            'published_at' => ['nullable', 'date'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = MediaStorage::store($request->file('thumbnail'), 'posts');
        }

        $publishedAt = $validated['status'] === Post::STATUS_PUBLISHED
            ? ($validated['published_at'] ?? now())
            : ($validated['published_at'] ?? null);

        Post::query()->create([
            'type' => $validated['type'],
            'title' => $validated['title'],
            'slug' => Post::generateUniqueSlug($validated['title']),
            'content' => $validated['content'],
            'thumbnail' => $thumbnailPath,
            'status' => $validated['status'],
            'published_at' => $publishedAt,
        ]);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Berita/pengumuman berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in([Post::TYPE_BERITA, Post::TYPE_PENGUMUMAN])],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'status' => ['required', Rule::in([Post::STATUS_DRAFT, Post::STATUS_PUBLISHED])],
            'published_at' => ['nullable', 'date'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $thumbnailPath = $post->thumbnail;
        if ($request->hasFile('thumbnail')) {
            MediaStorage::delete($post->thumbnail);
            $thumbnailPath = MediaStorage::store($request->file('thumbnail'), 'posts');
        }

        $slug = $post->title !== $validated['title']
            ? Post::generateUniqueSlug($validated['title'], $post->id)
            : $post->slug;

        $publishedAt = $validated['status'] === Post::STATUS_PUBLISHED
            ? ($validated['published_at'] ?? $post->published_at ?? now())
            : ($validated['published_at'] ?? null);

        $post->update([
            'type' => $validated['type'],
            'title' => $validated['title'],
            'slug' => $slug,
            'content' => $validated['content'],
            'thumbnail' => $thumbnailPath,
            'status' => $validated['status'],
            'published_at' => $publishedAt,
        ]);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Berita/pengumuman berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        MediaStorage::delete($post->thumbnail);
        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Berita/pengumuman berhasil dihapus.');
    }
}
