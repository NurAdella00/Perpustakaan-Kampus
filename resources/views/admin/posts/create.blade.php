<x-layouts.admin title="Tambah Berita / Pengumuman">
    <div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
        <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="type" class="block text-sm font-semibold text-slate-800">Tipe <span class="text-rose-600">*</span></label>
                    <select id="type" name="type" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                        <option value="berita" @selected(old('type') === 'berita')>Berita</option>
                        <option value="pengumuman" @selected(old('type') === 'pengumuman')>Pengumuman</option>
                    </select>
                    @error('type')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-semibold text-slate-800">Status <span class="text-rose-600">*</span></label>
                    <select id="status" name="status" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                        <option value="draft" @selected(old('status') === 'draft')>Draft</option>
                        <option value="published" @selected(old('status', 'published') === 'published')>Published</option>
                    </select>
                    @error('status')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="title" class="block text-sm font-semibold text-slate-800">Judul <span class="text-rose-600">*</span></label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    @error('title')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="published_at" class="block text-sm font-semibold text-slate-800">Tanggal Terbit <span class="text-xs font-normal text-slate-500">(opsional)</span></label>
                    <input id="published_at" type="datetime-local" name="published_at" value="{{ old('published_at') }}" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    @error('published_at')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="thumbnail" class="block text-sm font-semibold text-slate-800">Gambar Thumbnail</label>
                    <input id="thumbnail" type="file" name="thumbnail" accept=".jpg,.jpeg,.png,.webp" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-primary-800 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                    @error('thumbnail')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="content" class="block text-sm font-semibold text-slate-800">Isi Konten <span class="text-rose-600">*</span></label>
                    <textarea id="content" name="content" rows="7" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('content') }}</textarea>
                    @error('content')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-primary-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">Simpan</button>
                <a href="{{ route('admin.posts.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
