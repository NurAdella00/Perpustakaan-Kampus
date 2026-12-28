<x-layouts.app title="Beranda" description="Portal resmi Perpustakaan Kampus — cari koleksi buku, berita terbaru, pengumuman, fasilitas, dan usulan pengadaan buku baru.">
    {{-- 1. HERO SECTION --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-primary-950 via-primary-800 to-blue-800 text-white">
        <div class="academic-grid-pattern pointer-events-none absolute inset-0 opacity-70"></div>
        <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-accent-500/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-blue-400/20 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8 lg:py-24">
            <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-7">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-semibold tracking-wide text-accent-200 ring-1 ring-white/20 backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-accent-500"></span>
                        Portal Informasi &amp; Layanan Digital
                    </span>

                    <h1 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl">
                        Temukan Referensi Terbaik untuk <span class="text-accent-200">Riset &amp; Pembelajaran</span> Anda
                    </h1>

                    <p class="mt-4 max-w-2xl text-sm leading-relaxed text-blue-100 sm:text-base lg:text-lg">
                        Akses katalog koleksi buku tercetak, informasi ruang dan fasilitas belajar, berita terbaru, serta ajukan usulan pengadaan buku baru dengan cepat dan mudah.
                    </p>

                    {{-- Search Bar Katalog --}}
                    <form action="{{ route('catalog.index') }}" method="GET" class="mt-7 max-w-xl">
                        <label for="hero-search" class="sr-only">Cari buku berdasarkan judul atau penulis</label>
                        <div class="flex flex-col gap-2 rounded-2xl bg-white p-2 shadow-xl shadow-primary-950/30 sm:flex-row sm:items-center">
                            <div class="flex min-w-0 flex-1 items-center gap-2.5 px-3 py-1.5">
                                <svg class="h-5 w-5 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="11" cy="11" r="8" />
                                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                                </svg>
                                <input
                                    id="hero-search"
                                    type="search"
                                    name="q"
                                    placeholder="Cari judul buku, penulis, atau ISBN..."
                                    class="w-full min-w-0 border-0 bg-transparent text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-0"
                                >
                            </div>
                            <button
                                type="submit"
                                class="inline-flex shrink-0 items-center justify-center rounded-xl bg-accent-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-accent-700"
                            >
                                Cari Koleksi
                            </button>
                        </div>
                    </form>

                    <div class="mt-6 flex flex-wrap items-center gap-3 text-xs text-blue-100 sm:text-sm">
                        <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-1.5 font-semibold text-white underline decoration-accent-500 decoration-2 underline-offset-4 transition hover:text-accent-200">
                            Jelajahi Semua Buku
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                        </a>
                        <span class="text-white/40">&bull;</span>
                        <a href="{{ route('book-requests.create') }}" class="transition hover:text-white">Usulkan Buku Baru</a>
                    </div>
                </div>

                {{-- Hero Illustration Card --}}
                <div class="hidden lg:col-span-5 lg:block">
                    <div class="relative rounded-3xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur-md">
                        <div class="flex items-center justify-between border-b border-white/15 pb-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-accent-200">Ringkasan Koleksi</p>
                                <p class="mt-0.5 text-lg font-bold text-white">Perpustakaan Pusat</p>
                            </div>
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-accent-600 text-white shadow-lg">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                                </svg>
                            </span>
                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-4">
                            <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/10">
                                <p class="text-2xl font-extrabold text-white">{{ number_format($stats['titles']) }}</p>
                                <p class="mt-1 text-xs font-medium text-blue-100">Judul Buku Terdata</p>
                            </div>
                            <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/10">
                                <p class="text-2xl font-extrabold text-white">{{ number_format($stats['copies']) }}</p>
                                <p class="mt-1 text-xs font-medium text-blue-100">Total Eksemplar</p>
                            </div>
                            <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/10">
                                <p class="text-2xl font-extrabold text-white">{{ number_format($stats['categories']) }}</p>
                                <p class="mt-1 text-xs font-medium text-blue-100">Kategori Ilmu</p>
                            </div>
                            <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/10">
                                <p class="text-2xl font-extrabold text-white">{{ number_format($stats['facilities']) }}</p>
                                <p class="mt-1 text-xs font-medium text-blue-100">Fasilitas &amp; Ruang</p>
                            </div>
                        </div>

                        <div class="mt-5 flex items-center gap-3 rounded-2xl bg-primary-950/60 p-3.5 text-xs text-blue-100 ring-1 ring-white/10">
                            <svg class="h-5 w-5 shrink-0 text-accent-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                            <span>Layanan aktif Senin–Jumat pukul <strong class="text-white">08.00–17.00 WITA</strong></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. STATISTIK SINGKAT (Mobile & Tablet Emphasis) --}}
    <section class="relative z-10 mx-auto -mt-6 max-w-7xl px-4 sm:px-6 lg:px-8 lg:hidden">
        <div class="grid grid-cols-2 gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-md sm:grid-cols-4 sm:gap-4 sm:p-5">
            <div class="text-center">
                <p class="text-xl font-extrabold text-primary-800 sm:text-2xl">{{ number_format($stats['titles']) }}</p>
                <p class="mt-0.5 text-xs font-medium text-slate-600">Judul Buku</p>
            </div>
            <div class="text-center">
                <p class="text-xl font-extrabold text-primary-800 sm:text-2xl">{{ number_format($stats['copies']) }}</p>
                <p class="mt-0.5 text-xs font-medium text-slate-600">Eksemplar</p>
            </div>
            <div class="text-center">
                <p class="text-xl font-extrabold text-primary-800 sm:text-2xl">{{ number_format($stats['categories']) }}</p>
                <p class="mt-0.5 text-xs font-medium text-slate-600">Kategori</p>
            </div>
            <div class="text-center">
                <p class="text-xl font-extrabold text-primary-800 sm:text-2xl">{{ number_format($stats['facilities']) }}</p>
                <p class="mt-0.5 text-xs font-medium text-slate-600">Fasilitas</p>
            </div>
        </div>
    </section>

    {{-- 3. SAMBUTAN KEPALA PERPUSTAKAAN --}}
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8 lg:pt-20">
        <div class="grid items-center gap-8 rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8 lg:grid-cols-12 lg:p-10">
            <div class="lg:col-span-4">
                <div class="mx-auto flex aspect-[4/3] max-w-sm flex-col items-center justify-center rounded-2xl bg-gradient-to-br from-primary-50 via-blue-50 to-accent-50 p-6 text-center ring-1 ring-primary-100">
                    <span class="flex h-20 w-20 items-center justify-center rounded-full bg-primary-800 text-2xl font-bold text-white shadow-md ring-4 ring-white">
                        AR
                    </span>
                    <p class="mt-4 text-base font-bold text-primary-950">Dr. Arif Rahman, M.Hum.</p>
                    <p class="text-xs font-medium text-accent-700">Kepala Perpustakaan Kampus</p>
                </div>
            </div>
            <div class="lg:col-span-8">
                <p class="text-xs font-bold uppercase tracking-widest text-accent-600">Sambutan Pimpinan</p>
                <h2 class="mt-2 text-2xl font-bold tracking-tight text-primary-950 sm:text-3xl">
                    Selamat Datang di Portal Perpustakaan Kampus
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    Perpustakaan merupakan jantung aktivitas akademik perguruan tinggi. Melalui portal digital ini, kami berkomitmen menghadirkan akses informasi yang cepat, transparan, dan inklusif bagi seluruh mahasiswa, dosen, serta masyarakat umum.
                </p>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                    Kami juga mengundang sivitas akademika untuk berpartisipasi aktif mengusulkan buku referensi terbaru melalui layanan Usulan Buku agar koleksi perpustakaan senantiasa relevan dengan perkembangan ilmu pengetahuan.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('facilities.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-primary-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-900">
                        Lihat Fasilitas
                    </a>
                    <a href="{{ route('book-requests.create') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-primary-800 hover:text-primary-800">
                        Usulkan Pengadaan Buku
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. KOLEKSI BUKU TERBARU --}}
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8 lg:pt-20">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-accent-600">Katalog Pilihan</p>
                <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-primary-950 sm:text-3xl">
                    Koleksi Buku Terbaru
                </h2>
                <p class="mt-1 text-sm text-slate-600">Referensi pilihan yang siap mendukung perkuliahan dan penelitian Anda.</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="inline-flex shrink-0 items-center gap-1.5 text-sm font-semibold text-primary-800 transition hover:text-accent-600">
                Lihat Semua Koleksi
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
            </a>
        </div>

        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($latestBooks as $book)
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
                                'text-[11px] font-semibold',
                                'text-emerald-700' => $book->stock > 0,
                                'text-rose-600' => $book->stock <= 0,
                            ])>
                                {{ $book->stock > 0 ? "Stok: {$book->stock}" : 'Habis' }}
                            </span>
                        </div>
                        <h3 class="mt-3 line-clamp-2 text-base font-bold leading-snug text-primary-950 transition group-hover:text-primary-800">
                            <a href="{{ route('catalog.show', $book) }}">{{ $book->title }}</a>
                        </h3>
                        <p class="mt-1.5 truncate text-xs text-slate-600">{{ $book->author }}</p>
                        <div class="mt-auto pt-4">
                            <a href="{{ route('catalog.show', $book) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary-800 transition hover:text-accent-600">
                                Detail Buku
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6" /></svg>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">
                    Belum ada data koleksi buku.
                </div>
            @endforelse
        </div>
    </section>

    {{-- 5. BERITA & PENGUMUMAN TERBARU --}}
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8 lg:pt-20">
        <div class="grid gap-10 lg:grid-cols-12">
            {{-- Berita Terbaru --}}
            <div class="lg:col-span-7">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-accent-600">Kabar Kampus</p>
                        <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-primary-950">Berita Terbaru</h2>
                    </div>
                    <a href="{{ route('posts.index', ['type' => 'berita']) }}" class="shrink-0 text-sm font-semibold text-primary-800 transition hover:text-accent-600">
                        Semua Berita &rarr;
                    </a>
                </div>

                <div class="mt-6 space-y-4">
                    @forelse ($latestNews as $post)
                        <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition hover:shadow-md sm:flex-row">
                            <a href="{{ route('posts.show', $post) }}" class="block shrink-0 sm:w-48">
                                <x-post-thumbnail :post="$post" aspect="aspect-[16/9] sm:h-full sm:aspect-auto" />
                            </a>
                            <div class="flex min-w-0 flex-1 flex-col p-5">
                                <div class="flex items-center gap-2 text-xs text-slate-500">
                                    <span class="rounded-full bg-primary-50 px-2.5 py-0.5 font-semibold text-primary-800">Berita</span>
                                    <time datetime="{{ $post->published_at?->toDateString() }}">
                                        {{ $post->published_at?->locale('id')->translatedFormat('d M Y') }}
                                    </time>
                                </div>
                                <h3 class="mt-2 line-clamp-2 text-base font-bold leading-snug text-primary-950 group-hover:text-primary-800">
                                    <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                                </h3>
                                <p class="mt-1.5 line-clamp-2 text-sm text-slate-600">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($post->content), 120) }}
                                </p>
                                <a href="{{ route('posts.show', $post) }}" class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-primary-800 transition hover:text-accent-600">
                                    Baca Selengkapnya &rarr;
                                </a>
                            </div>
                        </article>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-center text-sm text-slate-500">
                            Belum ada berita yang dipublikasikan.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Pengumuman Terbaru --}}
            <div class="lg:col-span-5">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-accent-600">Informasi Penting</p>
                        <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-primary-950">Pengumuman</h2>
                    </div>
                    <a href="{{ route('posts.index', ['type' => 'pengumuman']) }}" class="shrink-0 text-sm font-semibold text-primary-800 transition hover:text-accent-600">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="mt-6 rounded-2xl border border-slate-200/80 bg-white p-2 shadow-sm">
                    @forelse ($announcements as $item)
                        <a href="{{ route('posts.show', $item) }}" class="group block rounded-xl p-4 transition hover:bg-accent-50/60">
                            <div class="flex items-center gap-2 text-xs">
                                <span class="rounded-full bg-accent-100 px-2.5 py-0.5 font-semibold text-accent-700">Pengumuman</span>
                                <time class="text-slate-500" datetime="{{ $item->published_at?->toDateString() }}">
                                    {{ $item->published_at?->locale('id')->translatedFormat('d M Y') }}
                                </time>
                            </div>
                            <h3 class="mt-2 text-sm font-bold leading-snug text-primary-950 group-hover:text-primary-800">
                                {{ $item->title }}
                            </h3>
                            <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-slate-600">
                                {{ \Illuminate\Support\Str::limit(strip_tags($item->content), 110) }}
                            </p>
                        </a>
                        @if (! $loop->last)
                            <div class="mx-4 border-t border-slate-100"></div>
                        @endif
                    @empty
                        <p class="p-6 text-center text-sm text-slate-500">Belum ada pengumuman terbaru.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- 6. VISI & MISI + PROGRAM STUDI --}}
    <section class="mt-14 bg-white py-14 border-y border-slate-200/80 lg:mt-20 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12">
                {{-- Visi & Misi --}}
                <div class="lg:col-span-5">
                    <p class="text-xs font-bold uppercase tracking-widest text-accent-600">Arah Pengembangan</p>
                    <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-primary-950">Visi &amp; Misi</h2>

                    <div class="mt-5 rounded-2xl bg-primary-800 p-6 text-white shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-wider text-accent-200">Visi</p>
                        <p class="mt-2 text-sm leading-relaxed text-blue-50 sm:text-base">
                            Menjadi pusat informasi, literasi, dan sumber belajar digital unggul yang mendukung mutu tridharma perguruan tinggi di tingkat nasional.
                        </p>
                    </div>

                    <div class="mt-4 rounded-2xl border border-slate-200 bg-slate-50 p-6">
                        <p class="text-xs font-bold uppercase tracking-wider text-primary-800">Misi</p>
                        <ul class="mt-3 space-y-2.5 text-sm text-slate-700">
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-accent-600"></span>
                                <span>Menyediakan koleksi buku dan sumber referensi ilmiah yang mutakhir serta relevan.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-accent-600"></span>
                                <span>Mengembangkan layanan perpustakaan digital yang cepat, mudah, dan responsif.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-accent-600"></span>
                                <span>Mendorong budaya riset, membaca, dan literasi informasi sivitas akademika.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                {{-- Program Studi Terkait --}}
                <div class="lg:col-span-7">
                    <p class="text-xs font-bold uppercase tracking-widest text-accent-600">Cakupan Akademik</p>
                    <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-primary-950">Program Studi yang Dilayani</h2>
                    <p class="mt-1.5 text-sm text-slate-600">Koleksi perpustakaan disusun selaras dengan kurikulum program studi di lingkungan kampus.</p>

                    <div class="mt-6 grid gap-3 sm:grid-cols-2">
                        @foreach ($studyPrograms as $program)
                            <div class="flex items-center gap-3.5 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm transition hover:border-primary-200">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-50 text-xs font-extrabold text-primary-800">
                                    {{ $program['level'] }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-primary-950">{{ $program['name'] }}</p>
                                    <p class="truncate text-xs text-slate-500">{{ $program['faculty'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. RINGKASAN FASILITAS --}}
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8 lg:pt-20">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-accent-600">Ruang &amp; Layanan</p>
                <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-primary-950 sm:text-3xl">Fasilitas Perpustakaan</h2>
                <p class="mt-1 text-sm text-slate-600">Lingkungan belajar nyaman yang mendukung fokus membaca maupun diskusi kelompok.</p>
            </div>
            <a href="{{ route('facilities.index') }}" class="inline-flex shrink-0 items-center gap-1.5 text-sm font-semibold text-primary-800 transition hover:text-accent-600">
                Semua Fasilitas &rarr;
            </a>
        </div>

        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($facilities as $facility)
                <article class="flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition hover:shadow-md">
                    <x-facility-image :facility="$facility" />
                    <div class="flex flex-1 flex-col p-4">
                        <h3 class="text-sm font-bold text-primary-950">{{ $facility->name }}</h3>
                        <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-600">{{ $facility->description }}</p>
                        @if ($facility->operating_hours)
                            <p class="mt-auto flex items-center gap-1.5 pt-3 text-[11px] font-medium text-primary-800">
                                <svg class="h-3.5 w-3.5 shrink-0 text-accent-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10" /><polyline points="12 6 12 12 16 14" />
                                </svg>
                                <span class="truncate">{{ $facility->operating_hours }}</span>
                            </p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- 8. CTA USULAN BUKU --}}
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8 lg:pt-20">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-primary-900 to-primary-800 px-6 py-10 text-white shadow-lg sm:px-10 sm:py-12">
            <div class="pointer-events-none absolute -right-12 -top-12 h-48 w-48 rounded-full bg-accent-500/25 blur-2xl"></div>
            <div class="relative flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
                <div class="max-w-2xl">
                    <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">Belum Menemukan Buku yang Anda Cari?</h2>
                    <p class="mt-2 text-sm text-blue-100 sm:text-base">
                        Sampaikan usulan pengadaan buku baru kepada tim perpustakaan. Setiap usulan akan ditinjau untuk periode pengadaan berikutnya.
                    </p>
                </div>
                <a href="{{ route('book-requests.create') }}" class="inline-flex shrink-0 items-center gap-2 rounded-xl bg-accent-600 px-6 py-3 text-sm font-semibold text-white shadow-md transition hover:bg-accent-700">
                    <span>Ajukan Usulan Buku</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                </a>
            </div>
        </div>
    </section>
</x-layouts.app>
