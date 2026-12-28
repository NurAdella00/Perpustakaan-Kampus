<x-layouts.app :title="$book->title" :description="'Detail koleksi buku '.$book->title.' oleh '.$book->author.' di Perpustakaan Kampus.'">
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-xs text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-primary-800">Beranda</a>
            <span>/</span>
            <a href="{{ route('catalog.index') }}" class="hover:text-primary-800">Katalog Buku</a>
            <span>/</span>
            <span class="max-w-xs truncate font-medium text-primary-800">{{ $book->title }}</span>
        </nav>

        {{-- Detail Card --}}
        <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
            <div class="grid gap-8 p-5 sm:p-8 lg:grid-cols-12 lg:gap-10 lg:p-10">
                {{-- Cover --}}
                <div class="lg:col-span-4">
                    <div class="mx-auto aspect-[3/4] max-w-sm overflow-hidden rounded-2xl shadow-lg ring-1 ring-slate-200">
                        <x-book-cover :book="$book" size="detail" />
                    </div>
                </div>

                {{-- Metadata --}}
                <div class="min-w-0 lg:col-span-8">
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('catalog.index', ['category' => $book->category]) }}" class="rounded-full bg-primary-50 px-3 py-1 text-xs font-semibold text-primary-800 transition hover:bg-primary-100">
                            {{ $book->category }}
                        </a>
                        <span @class([
                            'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold',
                            'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' => $book->stock > 0,
                            'bg-rose-50 text-rose-700 ring-1 ring-rose-200' => $book->stock <= 0,
                        ])>
                            <span @class([
                                'h-1.5 w-1.5 rounded-full',
                                'bg-emerald-500' => $book->stock > 0,
                                'bg-rose-500' => $book->stock <= 0,
                            ])></span>
                            {{ $book->stock > 0 ? "Tersedia ({$book->stock} eksemplar)" : 'Sedang Tidak Tersedia' }}
                        </span>
                    </div>

                    <h1 class="mt-4 text-2xl font-extrabold leading-tight tracking-tight text-primary-950 sm:text-3xl">
                        {{ $book->title }}
                    </h1>
                    <p class="mt-2 text-base font-medium text-slate-600">
                        Oleh <span class="text-slate-900">{{ $book->author }}</span>
                    </p>

                    {{-- Metadata Grid --}}
                    <dl class="mt-6 grid grid-cols-1 gap-3 rounded-2xl border border-slate-200/80 bg-slate-50/70 p-4 sm:grid-cols-2 sm:p-5">
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Penulis</dt>
                            <dd class="mt-0.5 text-sm font-semibold text-slate-900">{{ $book->author }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Penerbit</dt>
                            <dd class="mt-0.5 text-sm font-semibold text-slate-900">{{ $book->publisher ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tahun Terbit</dt>
                            <dd class="mt-0.5 text-sm font-semibold text-slate-900">{{ $book->year ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Kategori</dt>
                            <dd class="mt-0.5 text-sm font-semibold text-slate-900">{{ $book->category }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">ISBN</dt>
                            <dd class="mt-0.5 font-mono text-sm font-semibold text-slate-900">{{ $book->isbn ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jumlah Stok</dt>
                            <dd class="mt-0.5 text-sm font-semibold text-slate-900">{{ $book->stock }} eksemplar</dd>
                        </div>
                    </dl>

                    {{-- Deskripsi --}}
                    <div class="mt-6">
                        <h2 class="text-sm font-bold uppercase tracking-wider text-primary-950">Deskripsi Buku</h2>
                        <p class="mt-2.5 text-sm leading-relaxed text-slate-600 sm:text-base">
                            {{ $book->description ?: 'Belum ada deskripsi untuk buku ini.' }}
                        </p>
                    </div>

                    {{-- Info Peminjaman --}}
                    <div class="mt-6 flex items-start gap-3 rounded-2xl border border-accent-200 bg-accent-50/70 p-4 text-xs text-slate-700 sm:text-sm">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-accent-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="16" x2="12" y2="12" />
                            <line x1="12" y1="8" x2="12.01" y2="8" />
                        </svg>
                        <span>Peminjaman dilakukan langsung di meja sirkulasi Perpustakaan Pusat dengan membawa KTM aktif (maks. 7 hari, dapat diperpanjang 1 kali).</span>
                    </div>

                    {{-- Actions --}}
                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-primary-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-900">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12" /><polyline points="12 19 5 12 12 5" /></svg>
                            <span>Kembali ke Katalog</span>
                        </a>
                        <a href="{{ route('book-requests.create') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-accent-600 hover:text-accent-700">
                            Usulkan Edisi Lain
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Related Books --}}
        @if ($relatedBooks->isNotEmpty())
            <div class="mt-14">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-accent-600">Rekomendasi Serupa</p>
                        <h2 class="mt-1 text-xl font-bold text-primary-950 sm:text-2xl">Buku Lain di Kategori {{ $book->category }}</h2>
                    </div>
                    <a href="{{ route('catalog.index', ['category' => $book->category]) }}" class="shrink-0 text-sm font-semibold text-primary-800 hover:text-accent-600">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($relatedBooks as $related)
                        <article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition hover:shadow-md">
                            <a href="{{ route('catalog.show', $related) }}" class="block aspect-[16/10] overflow-hidden">
                                <x-book-cover :book="$related" class="transition duration-300 group-hover:scale-[1.03]" />
                            </a>
                            <div class="flex flex-1 flex-col p-4">
                                <h3 class="line-clamp-2 text-sm font-bold text-primary-950 group-hover:text-primary-800">
                                    <a href="{{ route('catalog.show', $related) }}">{{ $related->title }}</a>
                                </h3>
                                <p class="mt-1 truncate text-xs text-slate-600">{{ $related->author }}</p>
                                <p class="mt-auto pt-3 text-xs font-semibold {{ $related->stock > 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                    {{ $related->stock > 0 ? "Stok: {$related->stock}" : 'Habis' }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
</x-layouts.app>
