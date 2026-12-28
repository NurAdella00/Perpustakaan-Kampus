<?php

namespace App\Http\Controllers;

use App\Models\BookRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookRequestController extends Controller
{
    public function create(): View
    {
        $stats = [
            'pending' => BookRequest::query()->where('status', BookRequest::STATUS_PENDING)->count(),
            'approved' => BookRequest::query()->where('status', BookRequest::STATUS_APPROVED)->count(),
            'total' => BookRequest::query()->count(),
        ];

        return view('book-requests.create', compact('stats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $maxYear = (int) date('Y') + 1;

        $validated = $request->validate([
            'requester_name' => ['required', 'string', 'max:120'],
            'nim' => ['nullable', 'string', 'max:30'],
            'title' => ['required', 'string', 'max:200'],
            'author' => ['required', 'string', 'max:150'],
            'publisher' => ['nullable', 'string', 'max:150'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:'.$maxYear],
            'reason' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'requester_name.required' => 'Nama pengusul wajib diisi.',
            'title.required' => 'Judul buku wajib diisi.',
            'author.required' => 'Nama penulis wajib diisi.',
            'year.integer' => 'Tahun terbit harus berupa angka.',
            'year.min' => 'Tahun terbit minimal 1900.',
            'year.max' => 'Tahun terbit maksimal '.$maxYear.'.',
            'reason.required' => 'Alasan atau catatan usulan wajib diisi.',
            'reason.min' => 'Alasan usulan minimal 10 karakter.',
        ]);

        BookRequest::query()->create([
            ...$validated,
            'status' => BookRequest::STATUS_PENDING,
        ]);

        return redirect()
            ->route('book-requests.create')
            ->with('success', 'Terima kasih! Usulan buku "'.$validated['title'].'" berhasil dikirim dan akan segera ditinjau oleh tim Perpustakaan Kampus.');
    }
}
