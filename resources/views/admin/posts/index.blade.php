<x-layouts.admin title="Manajemen Berita & Pengumuman">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-slate-600">Kelola artikel berita dan pengumuman resmi perpustakaan.</p>
        <a href="{{ route('admin.posts.create') }}" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-primary-800 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-primary-900">
            + Tambah Berita / Pengumuman
        </a>
    </div>

    <form action="{{ route('admin.posts.index') }}" method="GET" class="mt-5 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-xs sm:flex-row">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul..." class="min-w-0 flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20">
        <select name="type" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            <option value="">Semua Tipe</option>
            <option value="berita" @selected($type === 'berita')>Berita</option>
            <option value="pengumuman" @selected($type === 'pengumuman')>Pengumuman</option>
        </select>
        <select name="status" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            <option value="">Semua Status</option>
            <option value="published" @selected($status === 'published')>Published</option>
            <option value="draft" @selected($status === 'draft')>Draft</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="rounded-xl bg-primary-800 px-4 py-2 text-sm font-semibold text-white hover:bg-primary-900">Filter</button>
            @if ($search !== '' || $type !== '' || $status !== '')
                <a href="{{ route('admin.posts.index') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">Reset</a>
            @endif
        </div>
    </form>

    <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Judul</th>
                        <th class="px-4 py-3.5">Tipe</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5">Tanggal Terbit</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($posts as $post)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <p class="max-w-sm truncate font-semibold text-primary-950">{{ $post->title }}</p>
                                <p class="max-w-sm truncate text-xs text-slate-500">/{{ $post->slug }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <span @class([
                                    'rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize',
                                    'bg-primary-50 text-primary-800' => $post->type === 'berita',
                                    'bg-accent-100 text-accent-700' => $post->type === 'pengumuman',
                                ])>{{ $post->type }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span @class([
                                    'rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize',
                                    'bg-emerald-50 text-emerald-700' => $post->status === 'published',
                                    'bg-slate-100 text-slate-600' => $post->status !== 'published',
                                ])>{{ $post->status }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">
                                {{ $post->published_at?->locale('id')->translatedFormat('d M Y') ?: '-' }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:border-primary-800 hover:text-primary-800">Edit</a>
                                    <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Hapus konten ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">Belum ada berita atau pengumuman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($posts->hasPages())
        <div class="mt-5">{{ $posts->links() }}</div>
    @endif
</x-layouts.admin>
