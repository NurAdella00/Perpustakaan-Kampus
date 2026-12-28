<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $category = trim((string) $request->string('category'));
        $sort = (string) $request->string('sort', 'terbaru');

        $query = Book::query();

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $like = '%'.$search.'%';
                $builder->where('title', 'like', $like)
                    ->orWhere('author', 'like', $like)
                    ->orWhere('publisher', 'like', $like)
                    ->orWhere('isbn', 'like', $like);
            });
        }

        if ($category !== '') {
            $query->where('category', $category);
        }

        match ($sort) {
            'judul' => $query->orderBy('title'),
            'tahun' => $query->orderByDesc('year')->orderBy('title'),
            'stok' => $query->orderByDesc('stock')->orderBy('title'),
            default => $query->latest()->orderBy('title'),
        };

        $books = $query->paginate(9)->withQueryString();

        $categories = Book::query()
            ->select('category')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('category')
            ->orderBy('category')
            ->get();

        $totalBooks = Book::query()->count();

        return view('catalog.index', compact(
            'books',
            'categories',
            'totalBooks',
            'search',
            'category',
            'sort',
        ));
    }

    public function show(Book $book): View
    {
        $relatedBooks = Book::query()
            ->where('category', $book->category)
            ->whereKeyNot($book->id)
            ->latest()
            ->take(4)
            ->get();

        return view('catalog.show', compact('book', 'relatedBooks'));
    }
}
