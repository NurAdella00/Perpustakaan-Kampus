@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'match' => 'home'],
        ['label' => 'Katalog Buku', 'route' => 'catalog.index', 'match' => 'catalog.*'],
        ['label' => 'Berita', 'route' => 'posts.index', 'match' => 'posts.*'],
        ['label' => 'Fasilitas', 'route' => 'facilities.index', 'match' => 'facilities.*'],
    ];
@endphp

<header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur-md">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:h-[72px] sm:px-6 lg:px-8">
        {{-- Brand / Logo --}}
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-800 focus-visible:ring-offset-2 rounded-lg">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary-800 text-white shadow-sm ring-1 ring-primary-900/10">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                    <path d="M8 7h8" />
                    <path d="M8 11h5" />
                </svg>
            </span>
            <span class="min-w-0 leading-tight">
                <span class="block truncate text-sm font-bold tracking-tight text-primary-950 sm:text-base">
                    Perpustakaan Kampus
                </span>
                <span class="hidden truncate text-[11px] font-medium text-slate-500 sm:block">
                    Portal Informasi &amp; Layanan Digital
                </span>
            </span>
        </a>

        {{-- Desktop Navigation --}}
        <nav aria-label="Navigasi utama" class="hidden items-center gap-1 md:flex">
            @foreach ($navItems as $item)
                @php $isActive = request()->routeIs($item['match']); @endphp
                <a
                    href="{{ route($item['route']) }}"
                    @class([
                        'rounded-lg px-3.5 py-2 text-sm font-medium transition-colors',
                        'bg-primary-50 text-primary-800 font-semibold' => $isActive,
                        'text-slate-600 hover:bg-slate-100 hover:text-primary-800' => ! $isActive,
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @endforeach

            <a
                href="{{ route('book-requests.create') }}"
                @class([
                    'ml-2 inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-sm font-semibold shadow-sm transition-colors',
                    'bg-accent-700 text-white' => request()->routeIs('book-requests.*'),
                    'bg-accent-600 text-white hover:bg-accent-700' => ! request()->routeIs('book-requests.*'),
                ])
            >
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                <span>Usulan Buku</span>
            </a>
        </nav>

        {{-- Mobile Hamburger Button --}}
        <button
            type="button"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-controls="mobile-menu"
            aria-label="Buka menu navigasi"
            class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 transition hover:bg-slate-50 hover:text-primary-800 md:hidden"
        >
            <svg x-show="!open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg x-cloak x-show="open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M18 6L6 18M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Mobile Drawer --}}
    <div
        x-cloak
        x-show="open"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        @click.outside="open = false"
        id="mobile-menu"
        class="border-t border-slate-200 bg-white px-4 pb-5 pt-3 shadow-lg md:hidden"
    >
        <nav aria-label="Navigasi mobile" class="flex flex-col gap-1">
            @foreach ($navItems as $item)
                @php $isActive = request()->routeIs($item['match']); @endphp
                <a
                    href="{{ route($item['route']) }}"
                    @click="open = false"
                    @class([
                        'rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors',
                        'bg-primary-50 text-primary-800 font-semibold' => $isActive,
                        'text-slate-700 hover:bg-slate-100' => ! $isActive,
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @endforeach

            <div class="mt-2 border-t border-slate-100 pt-3">
                <a
                    href="{{ route('book-requests.create') }}"
                    @click="open = false"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-accent-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-accent-700"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    <span>Ajukan Usulan Buku</span>
                </a>
            </div>
        </nav>
    </div>
</header>
