<x-layouts.app title="Fasilitas Perpustakaan" description="Daftar ruangan, sarana belajar, layanan digital, dan jam operasional Perpustakaan Kampus.">
    <section class="border-b border-slate-200/80 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-12">
            <nav aria-label="Breadcrumb" class="mb-3 flex items-center gap-2 text-xs text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-primary-800">Beranda</a>
                <span>/</span>
                <span class="font-medium text-primary-800">Fasilitas</span>
            </nav>
            <h1 class="text-2xl font-extrabold tracking-tight text-primary-950 sm:text-3xl">Fasilitas &amp; Layanan Perpustakaan</h1>
            <p class="mt-1.5 max-w-2xl text-sm text-slate-600 sm:text-base">
                Berbagai ruang baca, diskusi, dan sarana penunjang riset tersedia untuk memberikan pengalaman belajar yang nyaman bagi seluruh sivitas akademika.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($facilities as $facility)
                <article class="flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <x-facility-image :facility="$facility" />
                    <div class="flex flex-1 flex-col p-5">
                        <h2 class="text-lg font-bold text-primary-950">{{ $facility->name }}</h2>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            {{ $facility->description }}
                        </p>
                        @if ($facility->operating_hours)
                            <div class="mt-auto pt-5">
                                <div class="flex items-center gap-2 rounded-xl bg-primary-50/80 px-3.5 py-2.5 text-xs font-semibold text-primary-800 ring-1 ring-primary-100">
                                    <svg class="h-4 w-4 shrink-0 text-accent-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="10" /><polyline points="12 6 12 12 16 14" />
                                    </svg>
                                    <span>{{ $facility->operating_hours }}</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center text-sm text-slate-500">
                    Belum ada data fasilitas yang tersedia.
                </div>
            @endforelse
        </div>

        {{-- Tata Tertib & Jam Layanan Umum --}}
        <div class="mt-12 grid gap-6 lg:grid-cols-2">
            <div class="rounded-3xl bg-primary-900 p-6 text-white shadow-sm sm:p-8">
                <p class="text-xs font-bold uppercase tracking-widest text-accent-200">Informasi Layanan</p>
                <h2 class="mt-1.5 text-xl font-bold sm:text-2xl">Jam Operasional Utama</h2>
                <ul class="mt-5 space-y-3 text-sm text-blue-100">
                    <li class="flex items-center justify-between gap-4 border-b border-white/15 pb-3">
                        <span>Senin – Kamis</span>
                        <span class="font-semibold text-white">08.00 – 17.00 WITA</span>
                    </li>
                    <li class="flex items-center justify-between gap-4 border-b border-white/15 pb-3">
                        <span>Jumat (Istirahat 11.30–13.30)</span>
                        <span class="font-semibold text-white">08.00 – 17.00 WITA</span>
                    </li>
                    <li class="flex items-center justify-between gap-4 border-b border-white/15 pb-3">
                        <span>Sabtu</span>
                        <span class="font-semibold text-white">08.00 – 13.00 WITA</span>
                    </li>
                    <li class="flex items-center justify-between gap-4">
                        <span>Minggu &amp; Hari Libur Nasional</span>
                        <span class="text-blue-300">Tutup</span>
                    </li>
                </ul>
            </div>

            <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
                <p class="text-xs font-bold uppercase tracking-widest text-accent-600">Panduan Pengunjung</p>
                <h2 class="mt-1.5 text-xl font-bold text-primary-950 sm:text-2xl">Tata Tertib Umum</h2>
                <ul class="mt-5 space-y-3 text-sm text-slate-600">
                    <li class="flex items-start gap-2.5">
                        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-accent-600"></span>
                        <span>Menunjukkan Kartu Tanda Mahasiswa (KTM) atau kartu anggota saat memasuki area layanan.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-accent-600"></span>
                        <span>Menitipkan tas dan jaket di loker yang tersedia sebelum masuk ke ruang koleksi.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-accent-600"></span>
                        <span>Menjaga ketenangan di Ruang Baca Utama dan menggunakan Ruang Diskusi untuk kerja kelompok.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-accent-600"></span>
                        <span>Mengembalikan buku pinjaman tepat waktu atau mengajukan perpanjangan di meja sirkulasi.</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>
</x-layouts.app>
