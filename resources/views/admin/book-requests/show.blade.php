<x-layouts.admin title="Detail Usulan Buku">
    <div class="max-w-3xl space-y-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Usulan #{{ $bookRequest->id }}</p>
                    <h2 class="mt-1 text-xl font-bold text-primary-950">{{ $bookRequest->title }}</h2>
                </div>
                <span @class([
                    'rounded-full px-3 py-1 text-xs font-bold capitalize',
                    'bg-amber-100 text-amber-800' => $bookRequest->status === 'pending',
                    'bg-emerald-100 text-emerald-800' => $bookRequest->status === 'approved',
                    'bg-rose-100 text-rose-800' => $bookRequest->status === 'rejected',
                ])>{{ $bookRequest->status }}</span>
            </div>

            <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold text-slate-500">Nama Pengusul</dt>
                    <dd class="mt-0.5 text-sm font-semibold text-slate-900">{{ $bookRequest->requester_name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-500">NIM</dt>
                    <dd class="mt-0.5 text-sm font-semibold text-slate-900">{{ $bookRequest->nim ?: 'Dosen / Tanpa NIM' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-500">Penulis</dt>
                    <dd class="mt-0.5 text-sm font-semibold text-slate-900">{{ $bookRequest->author }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-500">Penerbit &amp; Tahun</dt>
                    <dd class="mt-0.5 text-sm font-semibold text-slate-900">{{ $bookRequest->publisher ?: '-' }}@if($bookRequest->year) ({{ $bookRequest->year }})@endif</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold text-slate-500">Alasan / Catatan Usulan</dt>
                    <dd class="mt-1 rounded-xl bg-slate-50 p-4 text-sm leading-relaxed text-slate-700">{{ $bookRequest->reason ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-500">Tanggal Pengajuan</dt>
                    <dd class="mt-0.5 text-xs text-slate-600">{{ $bookRequest->created_at?->locale('id')->translatedFormat('d F Y, H:i') }}</dd>
                </div>
            </dl>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-5">
                <form action="{{ route('admin.book-requests.status', $bookRequest) }}" method="POST" class="flex flex-wrap items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <label for="status" class="text-xs font-semibold text-slate-600">Ubah Status:</label>
                    <select id="status" name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="pending" @selected($bookRequest->status === 'pending')>Pending</option>
                        <option value="approved" @selected($bookRequest->status === 'approved')>Approved</option>
                        <option value="rejected" @selected($bookRequest->status === 'rejected')>Rejected</option>
                    </select>
                    <button type="submit" class="rounded-xl bg-primary-800 px-4 py-2 text-sm font-semibold text-white hover:bg-primary-900">Perbarui</button>
                </form>

                <a href="{{ route('admin.book-requests.index') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    &larr; Kembali
                </a>
            </div>
        </div>
    </div>
</x-layouts.admin>
