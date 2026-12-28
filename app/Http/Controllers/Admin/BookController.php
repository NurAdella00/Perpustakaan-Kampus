<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $category = trim((string) $request->string('category'));

        $query = Book::query();

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($builder) use ($like) {
                $builder->where('title', 'like', $like)
                    ->orWhere('author', 'like', $like)
                    ->orWhere('isbn', 'like', $like);
            });
        }

        if ($category !== '') {
            $query->where('category', $category);
        }

        $books = $query->latest()->paginate(10)->withQueryString();
        $categories = Book::query()->distinct()->orderBy('category')->pluck('category');

        return view('admin.books.index', compact('books', 'categories', 'search', 'category'));
    }

    public function create(): View
    {
        return view('admin.books.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $maxYear = (int) date('Y') + 1;

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:'.$maxYear],
            'category' => ['required', 'string', 'max:100'],
            'isbn' => ['nullable', 'string', 'max:32', 'unique:books,isbn'],
            'stock' => ['required', 'integer', 'min:0'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = MediaStorage::store($request->file('cover_image'), 'books');
        }

        Book::query()->create([
            'title' => $validated['title'],
            'slug' => Book::generateUniqueSlug($validated['title']),
            'author' => $validated['author'],
            'publisher' => $validated['publisher'] ?? null,
            'year' => $validated['year'] ?? null,
            'category' => $validated['category'],
            'isbn' => $validated['isbn'] ?? null,
            'stock' => $validated['stock'],
            'cover_image' => $coverPath,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku baru berhasil ditambahkan ke katalog.');
    }

    public function edit(Book $book): View
    {
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $maxYear = (int) date('Y') + 1;

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:'.$maxYear],
            'category' => ['required', 'string', 'max:100'],
            'isbn' => ['nullable', 'string', 'max:32', Rule::unique('books', 'isbn')->ignore($book->id)],
            'stock' => ['required', 'integer', 'min:0'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);

        $coverPath = $book->cover_image;
        if ($request->hasFile('cover_image')) {
            MediaStorage::delete($book->cover_image);
            $coverPath = MediaStorage::store($request->file('cover_image'), 'books');
        }

        $slug = $book->title !== $validated['title']
            ? Book::generateUniqueSlug($validated['title'], $book->id)
            : $book->slug;

        $book->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'author' => $validated['author'],
            'publisher' => $validated['publisher'] ?? null,
            'year' => $validated['year'] ?? null,
            'category' => $validated['category'],
            'isbn' => $validated['isbn'] ?? null,
            'stock' => $validated['stock'],
            'cover_image' => $coverPath,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('admin.books.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        MediaStorage::delete($book->cover_image);
        $book->delete();

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku berhasil dihapus dari katalog.');
    }
}
