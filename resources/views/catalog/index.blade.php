<x-layouts.app title="Katalog Koleksi Buku" description="Jelajahi katalog buku Perpustakaan Kampus berdasarkan judul, penulis, penerbit, ISBN, dan kategori.">
    {{-- Page Header --}}
    <section class="border-b border-slate-200/80 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-12">
            <nav aria-label="Breadcrumb" class="mb-3 flex items-center gap-2 text-xs text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-primary-800">Beranda</a>
                <span>/</span>
                <span class="font-medium text-primary-800">Katalog Buku</span>
            </nav>
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-primary-950 sm:text-3xl">Katalog Koleksi Buku</h1>
                    <p class="mt-1.5 max-w-2xl text-sm text-slate-600 sm:text-base">
                        Temukan koleksi buku akademik berdasarkan judul, nama penulis, ISBN, atau kategori bidang ilmu.
                    </p>
                </div>
                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-primary-50 px-3.5 py-1.5 text-xs font-semibold text-primary-800 ring-1 ring-primary-100">
                    <span>{{ number_format($books->total()) }}</span> buku ditemukan
                </span>
            </div>

            {{-- Search & Filter Form --}}
            <form action="{{ route('catalog.index') }}" method="GET" class="mt-7 rounded-2xl border border-slate-200 bg-slate-50 p-3 sm:p-4">
                <div class="grid gap-3 md:grid-cols-12">
                    <div class="md:col-span-5">
                        <label for="catalog-q" class="sr-only">Cari buku</label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8" /><line x1="21" y1="21" x2="16.65" y2="16.65" />
                            </svg>
                            <input
                                id="catalog-q"
                                type="search"
                                name="q"
                                value="{{ $search }}"
                                placeholder="Cari judul, penulis, penerbit, ISBN..."
                                class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-4 text-sm text-slate-800 placeholder:text-slate-400 focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20"
                            >
                        </div>
                    </div>

                    <div class="md:col-span-3">
                        <label for="catalog-category" class="sr-only">Filter kategori</label>
                        <select
                            id="catalog-category"
                            name="category"
                            class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20"
                        >
                            <option value="">Semua Kategori ({{ $totalBooks }})</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->category }}" @selected($category === $cat->category)>
                                    {{ $cat->category }} ({{ $cat->total }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label for="catalog-sort" class="sr-only">Urutkan</label>
                        <select
                            id="catalog-sort"
                            name="sort"
                            class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20"
                        >
                            <option value="terbaru" @selected($sort === 'terbaru')>Terbaru</option>
                            <option value="judul" @selected($sort === 'judul')>Judul A–Z</option>
                            <option value="tahun" @selected($sort === 'tahun')>Tahun Terbaru</option>
                            <option value="stok" @selected($sort === 'stok')>Stok Terbanyak</option>
                        </select>
                    </div>

                    <div class="flex gap-2 md:col-span-2">
                        <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-xl bg-primary-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-900">
                            Terapkan
                        </button>
                        @if ($search !== '' || $category !== '' || $sort !== 'terbaru')
                            <a href="{{ route('catalog.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100" title="Reset filter">
                                Reset
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            {{-- Category Quick Filter Chips --}}
            <div class="mt-4 flex flex-wrap gap-2">
                <a
                    href="{{ route('catalog.index', array_filter(['q' => $search, 'sort' => $sort !== 'terbaru' ? $sort : null])) }}"
                    @class([
                        'rounded-full px-3.5 py-1.5 text-xs font-semibold transition',
                        'bg-primary-800 text-white shadow-sm' => $category === '',
                        'bg-slate-100 text-slate-700 hover:bg-primary-50 hover:text-primary-800' => $category !== '',
                    ])
                >
                    Semua
                </a>
                @foreach ($categories as $cat)
                    <a
                        href="{{ route('catalog.index', array_filter(['q' => $search, 'category' => $cat->category, 'sort' => $sort !== 'terbaru' ? $sort : null])) }}"
                        @class([
                            'rounded-full px-3.5 py-1.5 text-xs font-semibold transition',
                            'bg-primary-800 text-white shadow-sm' => $category === $cat->category,
                            'bg-slate-100 text-slate-700 hover:bg-primary-50 hover:text-primary-800' => $category !== $cat->category,
                        ])
                    >
                        {{ $cat->category }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Book Grid --}}
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        @if ($books->isEmpty())
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8" /><line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                </span>
                <h2 class="mt-4 text-lg font-bold text-primary-950">Buku Tidak Ditemukan</h2>
                <p class="mt-1.5 text-sm text-slate-600">
                    Coba gunakan kata kunci atau kategori lain, atau ajukan buku tersebut melalui form usulan.
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('catalog.index') }}" class="rounded-xl bg-primary-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-900">
                        Tampilkan Semua Buku
                    </a>
                    <a href="{{ route('book-requests.create') }}" class="rounded-xl bg-accent-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-accent-700">
                        Usulkan Buku Baru
                    </a>
                </div>
            </div>
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($books as $book)
                    <article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <a href="{{ route('catalog.show', $book) }}" class="block aspect-[16/10] overflow-hidden">
                            <x-book-cover :book="$book" class="transition duration-300 group-hover:scale-[1.03]" />
                        </a>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-full bg-primary-50 px-2.5 py-1 text-[11px] font-semibold text-primary-800">
                                    {{ $book->category }}
                                </span>
                                <span @class([
                                    'rounded-full px-2.5 py-0.5 text-[11px] font-semibold',
                                    'bg-emerald-50 text-emerald-700' => $book->stock > 0,
                                    'bg-rose-50 text-rose-700' => $book->stock <= 0,
                                ])>
                                    {{ $book->stock > 0 ? "Tersedia: {$book->stock}" : 'Stok Habis' }}
                                </span>
                            </div>

                            <h2 class="mt-3 line-clamp-2 text-base font-bold leading-snug text-primary-950 transition group-hover:text-primary-800">
                                <a href="{{ route('catalog.show', $book) }}">{{ $book->title }}</a>
                            </h2>

                            <p class="mt-1.5 truncate text-xs text-slate-600">
                                {{ $book->author }}
                            </p>

                            <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-slate-500">
                                @if ($book->publisher)
                                    <span>{{ $book->publisher }}</span>
                                @endif
                                @if ($book->year)
                                    <span>&bull; {{ $book->year }}</span>
                                @endif
                            </div>

                            <div class="mt-auto pt-4">
                                <a href="{{ route('catalog.show', $book) }}" class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-primary-100 bg-primary-50/70 px-4 py-2 text-sm font-semibold text-primary-800 transition hover:bg-primary-800 hover:text-white">
                                    <span>Lihat Detail</span>
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6" /></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if ($books->hasPages())
                <div class="mt-10">
                    {{ $books->links() }}
                </div>
            @endif
        @endif
    </section>
</x-layouts.app>
