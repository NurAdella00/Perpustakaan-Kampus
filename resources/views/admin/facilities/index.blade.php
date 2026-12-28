<x-layouts.admin title="Manajemen Fasilitas">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-slate-600">Kelola informasi ruangan, layanan, gambar, dan jam operasional perpustakaan.</p>
        <a href="{{ route('admin.facilities.create') }}" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-primary-800 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-primary-900">
            + Tambah Fasilitas
        </a>
    </div>

    <form action="{{ route('admin.facilities.index') }}" method="GET" class="mt-5 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-xs sm:flex-row">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau deskripsi fasilitas..." class="min-w-0 flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        <div class="flex gap-2">
            <button type="submit" class="rounded-xl bg-primary-800 px-4 py-2 text-sm font-semibold text-white hover:bg-primary-900">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.facilities.index') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">Reset</a>
            @endif
        </div>
    </form>

    <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Fasilitas</th>
                        <th class="px-4 py-3.5">Jam Operasional</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($facilities as $facility)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="h-12 w-16 shrink-0 overflow-hidden rounded-lg bg-primary-900 ring-1 ring-slate-200">
                                        @if ($facility->image)
                                            <img src="{{ \App\Support\MediaStorage::url($facility->image) }}" alt="" class="h-full w-full object-cover">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center text-[10px] font-bold text-white">FAS</div>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-primary-950">{{ $facility->name }}</p>
                                        <p class="max-w-md truncate text-xs text-slate-500">{{ $facility->description }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">{{ $facility->operating_hours ?: '-' }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.facilities.edit', $facility) }}" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:border-primary-800 hover:text-primary-800">Edit</a>
                                    <form action="{{ route('admin.facilities.destroy', $facility) }}" method="POST" onsubmit="return confirm('Hapus fasilitas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-10 text-center text-sm text-slate-500">Belum ada fasilitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($facilities->hasPages())
        <div class="mt-5">{{ $facilities->links() }}</div>
    @endif
</x-layouts.admin>
