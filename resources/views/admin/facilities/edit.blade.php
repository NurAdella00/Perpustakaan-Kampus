<x-layouts.admin title="Edit Fasilitas">
    <div class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
        <form action="{{ route('admin.facilities.update', $facility) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-semibold text-slate-800">Nama Fasilitas <span class="text-rose-600">*</span></label>
                <input id="name" type="text" name="name" value="{{ old('name', $facility->name) }}" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                @error('name')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="operating_hours" class="block text-sm font-semibold text-slate-800">Jam Operasional</label>
                <input id="operating_hours" type="text" name="operating_hours" value="{{ old('operating_hours', $facility->operating_hours) }}" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                @error('operating_hours')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="image" class="block text-sm font-semibold text-slate-800">Ganti Gambar Fasilitas</label>
                @if ($facility->image)
                    <div class="mt-2 aspect-[16/10] w-40 overflow-hidden rounded-lg ring-1 ring-slate-200">
                        <img src="{{ \App\Support\MediaStorage::url($facility->image) }}" alt="" class="h-full w-full object-cover">
                    </div>
                @endif
                <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="mt-2 block w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-primary-800 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                @error('image')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-slate-800">Deskripsi <span class="text-rose-600">*</span></label>
                <textarea id="description" name="description" rows="4" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('description', $facility->description) }}</textarea>
                @error('description')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-primary-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-primary-900">Perbarui Fasilitas</button>
                <a href="{{ route('admin.facilities.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
