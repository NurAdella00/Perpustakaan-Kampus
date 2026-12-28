<footer class="mt-16 border-t border-primary-900/20 bg-primary-950 text-slate-200">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-14">
        <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
            {{-- Identitas --}}
            <div class="lg:col-span-1">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10 text-accent-500 ring-1 ring-white/15">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                            <path d="M8 7h8" />
                            <path d="M8 11h5" />
                        </svg>
                    </span>
                    <div class="leading-tight">
                        <span class="block text-base font-bold text-white">Perpustakaan Kampus</span>
                        <span class="block text-xs text-slate-300">Pusat Sumber Belajar &amp; Riset</span>
                    </div>
                </a>
                <p class="mt-4 text-sm leading-relaxed text-slate-300">
                    Mendukung kegiatan pendidikan, penelitian, dan pengabdian masyarakat melalui koleksi tercetak dan layanan digital yang mudah diakses.
                </p>
            </div>

            {{-- Tautan Cepat --}}
            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-accent-500">Tautan Penting</h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('home') }}" class="text-slate-300 transition hover:text-white">Beranda</a></li>
                    <li><a href="{{ route('catalog.index') }}" class="text-slate-300 transition hover:text-white">Katalog Koleksi Buku</a></li>
                    <li><a href="{{ route('posts.index') }}" class="text-slate-300 transition hover:text-white">Berita &amp; Pengumuman</a></li>
                    <li><a href="{{ route('facilities.index') }}" class="text-slate-300 transition hover:text-white">Fasilitas Perpustakaan</a></li>
                    <li><a href="{{ route('book-requests.create') }}" class="text-slate-300 transition hover:text-white">Form Usulan Buku</a></li>
                    <li><a href="{{ route('admin.login') }}" class="text-slate-400 transition hover:text-white">Login Admin</a></li>
                </ul>
            </div>

            {{-- Jam Layanan --}}
            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-accent-500">Jam Operasional</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-300">
                    <li class="flex justify-between gap-4 border-b border-white/10 pb-2">
                        <span>Senin – Jumat</span>
                        <span class="font-medium text-white">08.00 – 17.00 WITA</span>
                    </li>
                    <li class="flex justify-between gap-4 border-b border-white/10 pb-2">
                        <span>Sabtu</span>
                        <span class="font-medium text-white">08.00 – 13.00 WITA</span>
                    </li>
                    <li class="flex justify-between gap-4">
                        <span>Minggu &amp; Libur</span>
                        <span class="text-slate-400">Tutup</span>
                    </li>
                </ul>
            </div>

            {{-- Kontak --}}
            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-accent-500">Alamat &amp; Kontak</h3>
                <ul class="mt-4 space-y-3 text-sm text-slate-300">
                    <li class="flex items-start gap-2.5">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-accent-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                        <span>Gedung Perpustakaan Pusat Lt. 1–2, Jl. Pendidikan Kampus No. 10</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="h-4 w-4 shrink-0 text-accent-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                            <polyline points="22,6 12,13 2,6" />
                        </svg>
                        <a href="mailto:perpustakaan@kampus.ac.id" class="transition hover:text-white">perpustakaan@kampus.ac.id</a>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="h-4 w-4 shrink-0 text-accent-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                        <span>(0411) 555-0192</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-white/10 pt-6 text-xs text-slate-400 sm:flex-row">
            <p>&copy; {{ date('Y') }} Portal Perpustakaan Kampus. Hak cipta dilindungi.</p>
            <p>Layanan Informasi &amp; Katalog Akademik</p>
        </div>
    </div>
</footer>
