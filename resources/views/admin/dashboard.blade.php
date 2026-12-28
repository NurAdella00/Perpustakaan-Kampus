<x-layouts.admin title="Dashboard Admin">
    {{-- Welcome Banner --}}
    <div class="rounded-3xl bg-gradient-to-r from-primary-900 to-primary-800 p-6 text-white shadow-sm sm:p-7">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-accent-200">
                    Selamat Datang, {{ auth()->user()->role === 'admin' ? 'Administrator' : 'Editor' }}
                </p>
                <h2 class="mt-1 text-xl font-bold sm:text-2xl">{{ auth()->user()->name }}</h2>
                <p class="mt-1 text-xs text-blue-100 sm:text-sm">
                    Kelola koleksi buku, informasi berita/pengumuman, fasilitas, serta layanan perpustakaan dari satu panel.
                </p>
            </div>
            <a href="{{ route('admin.books.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-accent-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-accent-700">
                <span>+ Tambah Buku</span>
            </a>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold text-slate-500">Total Judul Buku</p>
            <p class="mt-2 text-2xl font-extrabold text-primary-950 sm:text-3xl">{{ number_format($stats['books']) }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ number_format($stats['copies']) }} total eksemplar</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold text-slate-500">Berita &amp; Pengumuman</p>
            <p class="mt-2 text-2xl font-extrabold text-primary-950 sm:text-3xl">{{ number_format($stats['posts']) }}</p>
            <p class="mt-1 text-xs text-emerald-700">{{ number_format($stats['published_posts']) }} terpublikasi</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <p class="text-xs font-semibold text-slate-500">Fasilitas</p>
            <p class="mt-2 text-2xl font-extrabold text-primary-950 sm:text-3xl">{{ number_format($stats['facilities']) }}</p>
            <p class="mt-1 text-xs text-slate-500">Ruang &amp; layanan aktif</p>
        </div>

        <div class="rounded-2xl border border-accent-200 bg-accent-50/70 p-5 shadow-xs">
            <p class="text-xs font-semibold text-accent-700">Usulan Buku Pending</p>
            <p class="mt-2 text-2xl font-extrabold text-accent-700 sm:text-3xl">{{ number_format($stats['pending_requests']) }}</p>
            <p class="mt-1 text-xs text-slate-600">dari {{ number_format($stats['total_requests']) }} total usulan</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        {{-- Recent Book Requests (Admin) or Recent Books (Editor) --}}
        <div class="lg:col-span-7">
            @if (auth()->user()->isAdmin())
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                        <h3 class="text-sm font-bold text-primary-950">Usulan Buku Terbaru</h3>
                        <a href="{{ route('admin.book-requests.index') }}" class="text-xs font-semibold text-primary-800 hover:text-accent-600">Kelola Semua &rarr;</a>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @forelse ($recentRequests as $req)
                            <div class="flex flex-col gap-2 px-5 py-3.5 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0">
                                    <a href="{{ route('admin.book-requests.show', $req) }}" class="block truncate text-sm font-semibold text-primary-950 hover:text-primary-800">
                                        {{ $req->title }}
                                    </a>
                                    <p class="text-xs text-slate-500">
                                        {{ $req->requester_name }}@if($req->nim) ({{ $req->nim }})@endif &bull; {{ $req->created_at?->diffForHumans() }}
                                    </p>
                                </div>
                                <span @class([
                                    'w-fit shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-semibold capitalize',
                                    'bg-amber-100 text-amber-800' => $req->status === 'pending',
                                    'bg-emerald-100 text-emerald-800' => $req->status === 'approved',
                                    'bg-rose-100 text-rose-800' => $req->status === 'rejected',
                                ])>
                                    {{ $req->status }}
                                </span>
                            </div>
                        @empty
                            <p class="px-5 py-8 text-center text-sm text-slate-500">Belum ada usulan buku.</p>
                        @endforelse
                    </div>
                </div>
            @else
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                        <h3 class="text-sm font-bold text-primary-950">Koleksi Buku Terbaru</h3>
                        <a href="{{ route('admin.books.index') }}" class="text-xs font-semibold text-primary-800 hover:text-accent-600">Kelola Buku &rarr;</a>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @forelse ($recentBooks as $book)
                            <div class="flex items-center justify-between gap-3 px-5 py-3.5">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-primary-950">{{ $book->title }}</p>
                                    <p class="truncate text-xs text-slate-500">{{ $book->author }} &bull; {{ $book->category }}</p>
                                </div>
                                <span class="shrink-0 rounded-full bg-primary-50 px-2.5 py-0.5 text-[11px] font-semibold text-primary-800">
                                    Stok: {{ $book->stock }}
                                </span>
                            </div>
                        @empty
                            <p class="px-5 py-8 text-center text-sm text-slate-500">Belum ada buku.</p>
                        @endforelse
                    </div>
                </div>
            @endif
        </div>

        {{-- Recent Posts --}}
        <div class="lg:col-span-5">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <h3 class="text-sm font-bold text-primary-950">Konten Terbaru</h3>
                    <a href="{{ route('admin.posts.index') }}" class="text-xs font-semibold text-primary-800 hover:text-accent-600">Kelola &rarr;</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($recentPosts as $post)
                        <div class="flex items-start justify-between gap-3 px-5 py-3.5">
                            <div class="min-w-0">
                                <a href="{{ route('admin.posts.edit', $post) }}" class="line-clamp-1 text-sm font-semibold text-primary-950 hover:text-primary-800">
                                    {{ $post->title }}
                                </a>
                                <p class="mt-0.5 text-xs text-slate-500 capitalize">
                                    {{ $post->type }} &bull; {{ $post->status }}
                                </p>
                            </div>
                            <span @class([
                                'shrink-0 rounded-full px-2 py-0.5 text-[10px] font-semibold',
                                'bg-emerald-100 text-emerald-700' => $post->status === 'published',
                                'bg-slate-100 text-slate-600' => $post->status !== 'published',
                            ])>
                                {{ $post->status === 'published' ? 'Published' : 'Draft' }}
                            </span>
                        </div>
                    @empty
                        <p class="px-5 py-8 text-center text-sm text-slate-500">Belum ada konten.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
