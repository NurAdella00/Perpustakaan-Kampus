<x-layouts.admin title="Tambah Buku Baru">
    <div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
        <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="title" class="block text-sm font-semibold text-slate-800">Judul Buku <span class="text-rose-600">*</span></label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20">
                    @error('title')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="author" class="block text-sm font-semibold text-slate-800">Penulis <span class="text-rose-600">*</span></label>
                    <input id="author" type="text" name="author" value="{{ old('author') }}" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20">
                    @error('author')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="publisher" class="block text-sm font-semibold text-slate-800">Penerbit</label>
                    <input id="publisher" type="text" name="publisher" value="{{ old('publisher') }}" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20">
                    @error('publisher')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="category" class="block text-sm font-semibold text-slate-800">Kategori <span class="text-rose-600">*</span></label>
                    <input id="category" type="text" name="category" value="{{ old('category') }}" required placeholder="Informatika, Manajemen, Hukum..." class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20">
                    @error('category')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="isbn" class="block text-sm font-semibold text-slate-800">ISBN</label>
                    <input id="isbn" type="text" name="isbn" value="{{ old('isbn') }}" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20">
                    @error('isbn')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="year" class="block text-sm font-semibold text-slate-800">Tahun Terbit</label>
                    <input id="year" type="number" name="year" value="{{ old('year') }}" min="1900" max="{{ date('Y') + 1 }}" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20">
                    @error('year')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="stock" class="block text-sm font-semibold text-slate-800">Stok <span class="text-rose-600">*</span></label>
                    <input id="stock" type="number" name="stock" value="{{ old('stock', 1) }}" min="0" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20">
                    @error('stock')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="cover_image" class="block text-sm font-semibold text-slate-800">Cover Buku <span class="text-xs font-normal text-slate-500">(JPG/PNG/WebP, maks 2 MB)</span></label>
                    <input id="cover_image" type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-primary-800 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-primary-900">
                    @error('cover_image')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="block text-sm font-semibold text-slate-800">Deskripsi</label>
                    <textarea id="description" name="description" rows="4" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20">{{ old('description') }}</textarea>
                    @error('description')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-primary-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">Simpan Buku</button>
                <a href="{{ route('admin.books.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
