<x-layouts.admin title="Manajemen Usulan Buku">
    <p class="text-sm text-slate-600">Tinjau usulan pengadaan buku dari mahasiswa &amp; dosen, lalu ubah statusnya (Pending / Approved / Rejected).</p>

    {{-- Status Tabs --}}
    <div class="mt-5 flex flex-wrap gap-2">
        <a href="{{ route('admin.book-requests.index', array_filter(['q' => $search])) }}" @class([
            'rounded-xl px-4 py-2 text-xs font-semibold transition',
            'bg-primary-800 text-white' => $status === '',
            'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' => $status !== '',
        ])>Semua ({{ $counts['all'] }})</a>
        <a href="{{ route('admin.book-requests.index', array_filter(['status' => 'pending', 'q' => $search])) }}" @class([
            'rounded-xl px-4 py-2 text-xs font-semibold transition',
            'bg-amber-500 text-white' => $status === 'pending',
            'bg-white border border-slate-200 text-amber-800 hover:bg-amber-50' => $status !== 'pending',
        ])>Pending ({{ $counts['pending'] }})</a>
        <a href="{{ route('admin.book-requests.index', array_filter(['status' => 'approved', 'q' => $search])) }}" @class([
            'rounded-xl px-4 py-2 text-xs font-semibold transition',
            'bg-emerald-600 text-white' => $status === 'approved',
            'bg-white border border-slate-200 text-emerald-700 hover:bg-emerald-50' => $status !== 'approved',
        ])>Approved ({{ $counts['approved'] }})</a>
        <a href="{{ route('admin.book-requests.index', array_filter(['status' => 'rejected', 'q' => $search])) }}" @class([
            'rounded-xl px-4 py-2 text-xs font-semibold transition',
            'bg-rose-600 text-white' => $status === 'rejected',
            'bg-white border border-slate-200 text-rose-700 hover:bg-rose-50' => $status !== 'rejected',
        ])>Rejected ({{ $counts['rejected'] }})</a>
    </div>

    <form action="{{ route('admin.book-requests.index') }}" method="GET" class="mt-4 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-xs sm:flex-row">
        @if ($status !== '')
            <input type="hidden" name="status" value="{{ $status }}">
        @endif
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama pengusul, NIM, judul, atau penulis..." class="min-w-0 flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        <div class="flex gap-2">
            <button type="submit" class="rounded-xl bg-primary-800 px-4 py-2 text-sm font-semibold text-white hover:bg-primary-900">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.book-requests.index', array_filter(['status' => $status])) }}" class="rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">Reset</a>
            @endif
        </div>
    </form>

    <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Pengusul</th>
                        <th class="px-4 py-3.5">Judul Buku</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5">Ubah Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($requests as $req)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $req->requester_name }}</p>
                                <p class="text-xs text-slate-500">{{ $req->nim ?: 'Dosen / Tanpa NIM' }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="max-w-xs truncate font-semibold text-primary-950">{{ $req->title }}</p>
                                <p class="max-w-xs truncate text-xs text-slate-500">{{ $req->author }}@if($req->year) ({{ $req->year }})@endif</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <span @class([
                                    'rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize',
                                    'bg-amber-100 text-amber-800' => $req->status === 'pending',
                                    'bg-emerald-100 text-emerald-800' => $req->status === 'approved',
                                    'bg-rose-100 text-rose-800' => $req->status === 'rejected',
                                ])>{{ $req->status }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <form action="{{ route('admin.book-requests.status', $req) }}" method="POST" class="flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                        <option value="pending" @selected($req->status === 'pending')>Pending</option>
                                        <option value="approved" @selected($req->status === 'approved')>Approved</option>
                                        <option value="rejected" @selected($req->status === 'rejected')>Rejected</option>
                                    </select>
                                    <button type="submit" class="rounded-lg bg-primary-800 px-2.5 py-1 text-xs font-semibold text-white hover:bg-primary-900">Simpan</button>
                                </form>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.book-requests.show', $req) }}" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:border-primary-800 hover:text-primary-800">Detail</a>
                                    <form action="{{ route('admin.book-requests.destroy', $req) }}" method="POST" onsubmit="return confirm('Hapus usulan buku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">Belum ada usulan buku.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($requests->hasPages())
        <div class="mt-5">{{ $requests->links() }}</div>
    @endif
</x-layouts.admin>
