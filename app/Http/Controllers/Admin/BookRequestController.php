<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookRequestController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->string('status');
        $search = trim((string) $request->string('q'));

        $query = BookRequest::query();

        if (in_array($status, [BookRequest::STATUS_PENDING, BookRequest::STATUS_APPROVED, BookRequest::STATUS_REJECTED], true)) {
            $query->where('status', $status);
        } else {
            $status = '';
        }

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($builder) use ($like) {
                $builder->where('requester_name', 'like', $like)
                    ->orWhere('nim', 'like', $like)
                    ->orWhere('title', 'like', $like)
                    ->orWhere('author', 'like', $like);
            });
        }

        $requests = $query->latest()->paginate(10)->withQueryString();

        $counts = [
            'all' => BookRequest::query()->count(),
            'pending' => BookRequest::query()->where('status', BookRequest::STATUS_PENDING)->count(),
            'approved' => BookRequest::query()->where('status', BookRequest::STATUS_APPROVED)->count(),
            'rejected' => BookRequest::query()->where('status', BookRequest::STATUS_REJECTED)->count(),
        ];

        return view('admin.book-requests.index', compact('requests', 'status', 'search', 'counts'));
    }

    public function show(BookRequest $bookRequest): View
    {
        return view('admin.book-requests.show', compact('bookRequest'));
    }

    public function updateStatus(Request $request, BookRequest $bookRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([
                BookRequest::STATUS_PENDING,
                BookRequest::STATUS_APPROVED,
                BookRequest::STATUS_REJECTED,
            ])],
        ]);

        $bookRequest->update(['status' => $validated['status']]);

        $label = match ($validated['status']) {
            BookRequest::STATUS_APPROVED => 'Disetujui (Approved)',
            BookRequest::STATUS_REJECTED => 'Ditolak (Rejected)',
            default => 'Menunggu (Pending)',
        };

        return back()->with('success', "Status usulan buku berhasil diubah menjadi {$label}.");
    }

    public function destroy(BookRequest $bookRequest): RedirectResponse
    {
        $bookRequest->delete();

        return redirect()->route('admin.book-requests.index')
            ->with('success', 'Usulan buku berhasil dihapus.');
    }
}
