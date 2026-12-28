<x-layouts.app title="Berita & Pengumuman" description="Informasi terbaru, kegiatan, workshop, dan pengumuman resmi dari Perpustakaan Kampus.">
    <section class="border-b border-slate-200/80 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-12">
            <nav aria-label="Breadcrumb" class="mb-3 flex items-center gap-2 text-xs text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-primary-800">Beranda</a>
                <span>/</span>
                <span class="font-medium text-primary-800">Berita &amp; Pengumuman</span>
            </nav>
            <h1 class="text-2xl font-extrabold tracking-tight text-primary-950 sm:text-3xl">Berita &amp; Pengumuman</h1>
            <p class="mt-1.5 max-w-2xl text-sm text-slate-600 sm:text-base">
                Ikuti perkembangan kegiatan literasi, penambahan koleksi baru, serta pengumuman jam layanan Perpustakaan Kampus.
            </p>

            {{-- Filter Tabs & Search --}}
            <div class="mt-7 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div class="flex flex-wrap gap-2">
                    <a
                        href="{{ route('posts.index', array_filter(['q' => $search])) }}"
                        @class([
                            'rounded-xl px-4 py-2 text-sm font-semibold transition',
                            'bg-primary-800 text-white shadow-sm' => $type === '',
                            'bg-slate-100 text-slate-700 hover:bg-primary-50 hover:text-primary-800' => $type !== '',
                        ])
                    >
                        Semua ({{ $counts['all'] }})
                    </a>
                    <a
                        href="{{ route('posts.index', array_filter(['type' => 'berita', 'q' => $search])) }}"
                        @class([
                            'rounded-xl px-4 py-2 text-sm font-semibold transition',
                            'bg-primary-800 text-white shadow-sm' => $type === 'berita',
                            'bg-slate-100 text-slate-700 hover:bg-primary-50 hover:text-primary-800' => $type !== 'berita',
                        ])
                    >
                        Berita ({{ $counts['berita'] }})
                    </a>
                    <a
                        href="{{ route('posts.index', array_filter(['type' => 'pengumuman', 'q' => $search])) }}"
                        @class([
                            'rounded-xl px-4 py-2 text-sm font-semibold transition',
                            'bg-accent-600 text-white shadow-sm' => $type === 'pengumuman',
                            'bg-slate-100 text-slate-700 hover:bg-accent-50 hover:text-accent-700' => $type !== 'pengumuman',
                        ])
                    >
                        Pengumuman ({{ $counts['pengumuman'] }})
                    </a>
                </div>

                <form action="{{ route('posts.index') }}" method="GET" class="flex w-full gap-2 md:w-auto">
                    @if ($type !== '')
                        <input type="hidden" name="type" value="{{ $type }}">
                    @endif
                    <label for="posts-q" class="sr-only">Cari berita atau pengumuman</label>
                    <input
                        id="posts-q"
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari judul atau isi..."
                        class="w-full min-w-0 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-primary-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary-800/20 md:w-64"
                    >
                    <button type="submit" class="shrink-0 rounded-xl bg-primary-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-primary-900">
                        Cari
                    </button>
                </form>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        @if ($posts->isEmpty())
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                <h2 class="text-lg font-bold text-primary-950">Tidak Ada Artikel Ditemukan</h2>
                <p class="mt-1.5 text-sm text-slate-600">Coba ubah filter kategori atau kata kunci pencarian.</p>
                <a href="{{ route('posts.index') }}" class="mt-5 inline-flex rounded-xl bg-primary-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">
                    Tampilkan Semua
                </a>
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    @php $isAnnouncement = $post->type === \App\Models\Post::TYPE_PENGUMUMAN; @endphp
                    <article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <a href="{{ route('posts.show', $post) }}" class="block overflow-hidden">
                            <x-post-thumbnail :post="$post" class="transition duration-300 group-hover:scale-[1.03]" />
                        </a>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span @class([
                                    'rounded-full px-2.5 py-0.5 font-semibold',
                                    'bg-accent-100 text-accent-700' => $isAnnouncement,
                                    'bg-primary-50 text-primary-800' => ! $isAnnouncement,
                                ])>
                                    {{ $isAnnouncement ? 'Pengumuman' : 'Berita' }}
                                </span>
                                <time class="text-slate-500" datetime="{{ $post->published_at?->toDateString() }}">
                                    {{ $post->published_at?->locale('id')->translatedFormat('d M Y') }}
                                </time>
                            </div>

                            <h2 class="mt-3 line-clamp-2 text-base font-bold leading-snug text-primary-950 transition group-hover:text-primary-800">
                                <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                            </h2>

                            <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-slate-600">
                                {{ \Illuminate\Support\Str::limit(strip_tags($post->content), 140) }}
                            </p>

                            <div class="mt-auto pt-4">
                                <a href="{{ route('posts.show', $post) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary-800 transition hover:text-accent-600">
                                    <span>Baca Selengkapnya</span>
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6" /></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($posts->hasPages())
                <div class="mt-10">
                    {{ $posts->links() }}
                </div>
            @endif
        @endif
    </section>
</x-layouts.app>
