<x-layouts.admin title="Manajemen Katalog Buku">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-slate-600">Kelola koleksi buku, stok, kategori, dan cover perpustakaan.</p>
        <a href="{{ route('admin.books.create') }}" class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-xl bg-primary-800 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-primary-900">
            + Tambah Buku
        </a>
    </div>

    <form action="{{ route('admin.books.index') }}" method="GET" class="mt-5 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-xs sm:flex-row">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul, penulis, atau ISBN..." class="min-w-0 flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20">
        <select name="category" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="rounded-xl bg-primary-800 px-4 py-2 text-sm font-semibold text-white hover:bg-primary-900">Filter</button>
            @if ($search !== '' || $category !== '')
                <a href="{{ route('admin.books.index') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">Reset</a>
            @endif
        </div>
    </form>

    <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Buku</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-4 py-3.5">Tahun</th>
                        <th class="px-4 py-3.5">Stok</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($books as $book)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="h-12 w-9 shrink-0 overflow-hidden rounded-md shadow-xs ring-1 ring-slate-200">
                                        @if ($book->cover_image)
                                            <img src="{{ \App\Support\MediaStorage::url($book->cover_image) }}" alt="" class="h-full w-full object-cover">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center bg-primary-800 text-[10px] font-bold text-white">BK</div>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="max-w-xs truncate font-semibold text-primary-950">{{ $book->title }}</p>
                                        <p class="max-w-xs truncate text-xs text-slate-500">{{ $book->author }}@if($book->isbn) &bull; {{ $book->isbn }}@endif</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="rounded-full bg-primary-50 px-2.5 py-0.5 text-xs font-semibold text-primary-800">{{ $book->category }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $book->year ?: '-' }}</td>
                            <td class="px-4 py-3.5">
                                <span @class([
                                    'rounded-full px-2.5 py-0.5 text-xs font-semibold',
                                    'bg-emerald-50 text-emerald-700' => $book->stock > 0,
                                    'bg-rose-50 text-rose-700' => $book->stock <= 0,
                                ])>{{ $book->stock }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.books.edit', $book) }}" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:border-primary-800 hover:text-primary-800">Edit</a>
                                    <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Hapus buku ini dari katalog?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">Belum ada data buku.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($books->hasPages())
        <div class="mt-5">{{ $books->links() }}</div>
    @endif
</x-layouts.admin>
