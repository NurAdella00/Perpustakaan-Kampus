<x-layouts.app title="Usulan Buku Baru" description="Formulir usulan pengadaan buku baru bagi mahasiswa dan dosen di Perpustakaan Kampus.">
    <section class="border-b border-slate-200/80 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-12">
            <nav aria-label="Breadcrumb" class="mb-3 flex items-center gap-2 text-xs text-slate-500">
                <a href="{{ route('home') }}" class="hover:text-primary-800">Beranda</a>
                <span>/</span>
                <span class="font-medium text-primary-800">Usulan Buku</span>
            </nav>
            <h1 class="text-2xl font-extrabold tracking-tight text-primary-950 sm:text-3xl">Form Usulan Pengadaan Buku</h1>
            <p class="mt-1.5 max-w-2xl text-sm text-slate-600 sm:text-base">
                Mahasiswa dan dosen dapat mengusulkan buku referensi baru yang belum tersedia di katalog Perpustakaan Kampus.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-12">
            {{-- Form Column --}}
            <div class="lg:col-span-8">
                @if (session('success'))
                    <div role="status" class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900 shadow-sm">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                            <polyline points="22 4 12 14.01 9 11.01" />
                        </svg>
                        <div>
                            <p class="font-bold">Usulan Berhasil Dikirim!</p>
                            <p class="mt-0.5">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                <div class="rounded-3xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-8">
                    <h2 class="text-lg font-bold text-primary-950">Data Usulan Buku</h2>
                    <p class="mt-1 text-xs text-slate-500 sm:text-sm">Kolom bertanda <span class="text-rose-600">*</span> wajib diisi.</p>

                    <form action="{{ route('book-requests.store') }}" method="POST" class="mt-6 space-y-5">
                        @csrf

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="requester_name" class="block text-sm font-semibold text-slate-800">
                                    Nama Pengusul <span class="text-rose-600">*</span>
                                </label>
                                <input
                                    id="requester_name"
                                    type="text"
                                    name="requester_name"
                                    value="{{ old('requester_name') }}"
                                    required
                                    placeholder="Contoh: Alya Rahmadhani"
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20 @error('requester_name') border-rose-500 @enderror"
                                >
                                @error('requester_name')
                                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="nim" class="block text-sm font-semibold text-slate-800">
                                    NIM <span class="text-xs font-normal text-slate-500">(opsional bagi dosen)</span>
                                </label>
                                <input
                                    id="nim"
                                    type="text"
                                    name="nim"
                                    value="{{ old('nim') }}"
                                    placeholder="Contoh: 230101042"
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20 @error('nim') border-rose-500 @enderror"
                                >
                                @error('nim')
                                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="title" class="block text-sm font-semibold text-slate-800">
                                Judul Buku <span class="text-rose-600">*</span>
                            </label>
                            <input
                                id="title"
                                type="text"
                                name="title"
                                value="{{ old('title') }}"
                                required
                                placeholder="Contoh: Laravel: Up & Running (3rd Edition)"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20 @error('title') border-rose-500 @enderror"
                            >
                            @error('title')
                                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid gap-5 sm:grid-cols-3">
                            <div class="sm:col-span-1">
                                <label for="author" class="block text-sm font-semibold text-slate-800">
                                    Nama Penulis <span class="text-rose-600">*</span>
                                </label>
                                <input
                                    id="author"
                                    type="text"
                                    name="author"
                                    value="{{ old('author') }}"
                                    required
                                    placeholder="Contoh: Matt Stauffer"
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20 @error('author') border-rose-500 @enderror"
                                >
                                @error('author')
                                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-1">
                                <label for="publisher" class="block text-sm font-semibold text-slate-800">
                                    Penerbit
                                </label>
                                <input
                                    id="publisher"
                                    type="text"
                                    name="publisher"
                                    value="{{ old('publisher') }}"
                                    placeholder="Contoh: O'Reilly Media"
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20 @error('publisher') border-rose-500 @enderror"
                                >
                                @error('publisher')
                                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-1">
                                <label for="year" class="block text-sm font-semibold text-slate-800">
                                    Tahun Terbit
                                </label>
                                <input
                                    id="year"
                                    type="number"
                                    name="year"
                                    value="{{ old('year') }}"
                                    min="1900"
                                    max="{{ date('Y') + 1 }}"
                                    placeholder="{{ date('Y') }}"
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20 @error('year') border-rose-500 @enderror"
                                >
                                @error('year')
                                    <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="reason" class="block text-sm font-semibold text-slate-800">
                                Alasan atau Catatan Usulan <span class="text-rose-600">*</span>
                            </label>
                            <textarea
                                id="reason"
                                name="reason"
                                rows="4"
                                required
                                placeholder="Jelaskan relevansi buku dengan mata kuliah, praktikum, penelitian, atau tugas akhir..."
                                class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20 @error('reason') border-rose-500 @enderror"
                            >{{ old('reason') }}</textarea>
                            @error('reason')
                                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-xs text-slate-500">
                                Usulan akan diperiksa terlebih dahulu oleh tim pengadaan perpustakaan.
                            </p>
                            <button
                                type="submit"
                                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-accent-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-accent-700"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="22" y1="2" x2="11" y2="13" />
                                    <polygon points="22 2 15 22 11 13 2 9 22 2" />
                                </svg>
                                <span>Kirim Usulan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Sidebar Info --}}
            <aside class="space-y-5 lg:col-span-4">
                <div class="rounded-3xl bg-primary-800 p-6 text-white shadow-sm">
                    <h2 class="text-base font-bold">Ringkasan Usulan Masuk</h2>
                    <div class="mt-4 grid grid-cols-3 gap-3 text-center">
                        <div class="rounded-2xl bg-white/10 p-3">
                            <p class="text-xl font-extrabold">{{ $stats['total'] }}</p>
                            <p class="mt-0.5 text-[11px] text-blue-100">Total</p>
                        </div>
                        <div class="rounded-2xl bg-white/10 p-3">
                            <p class="text-xl font-extrabold text-accent-200">{{ $stats['pending'] }}</p>
                            <p class="mt-0.5 text-[11px] text-blue-100">Ditinjau</p>
                        </div>
                        <div class="rounded-2xl bg-white/10 p-3">
                            <p class="text-xl font-extrabold text-emerald-300">{{ $stats['approved'] }}</p>
                            <p class="mt-0.5 text-[11px] text-blue-100">Disetujui</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                    <h2 class="text-base font-bold text-primary-950">Alur Peninjauan Usulan</h2>
                    <ol class="mt-4 space-y-4 text-sm text-slate-600">
                        <li class="flex gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary-50 text-xs font-bold text-primary-800">1</span>
                            <span><strong class="text-slate-900">Pengajuan Form:</strong> Isi data buku lengkap beserta alasan relevansi akademik.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary-50 text-xs font-bold text-primary-800">2</span>
                            <span><strong class="text-slate-900">Verifikasi Koleksi:</strong> Pustakawan mengecek ketersediaan stok dan kesesuaian kurikulum.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary-50 text-xs font-bold text-primary-800">3</span>
                            <span><strong class="text-slate-900">Persetujuan &amp; Pengadaan:</strong> Buku yang disetujui masuk daftar pengadaan periode berikutnya.</span>
                        </li>
                    </ol>
                </div>

                <div class="rounded-3xl border border-accent-200 bg-accent-50/70 p-6 text-sm text-slate-700">
                    <p class="font-bold text-primary-950">Sudah Cek Katalog?</p>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
                        Pastikan judul buku yang Anda usulkan belum tersedia di katalog koleksi perpustakaan.
                    </p>
                    <a href="{{ route('catalog.index') }}" class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold text-primary-800 hover:text-accent-700">
                        Cari di Katalog Buku &rarr;
                    </a>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.app>
