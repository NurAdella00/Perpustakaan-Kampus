<x-layouts.admin title="Manajemen Pengguna">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-slate-600">Kelola akun administrator dan editor portal perpustakaan (khusus role Admin).</p>
        <a href="{{ route('admin.users.create') }}" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-primary-800 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-primary-900">
            + Tambah Pengguna
        </a>
    </div>

    <form action="{{ route('admin.users.index') }}" method="GET" class="mt-5 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-xs sm:flex-row">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau email..." class="min-w-0 flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
        <select name="role" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            <option value="">Semua Role</option>
            <option value="admin" @selected($role === 'admin')>Admin</option>
            <option value="editor" @selected($role === 'editor')>Editor</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="rounded-xl bg-primary-800 px-4 py-2 text-sm font-semibold text-white hover:bg-primary-900">Filter</button>
            @if ($search !== '' || $role !== '')
                <a href="{{ route('admin.users.index') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">Reset</a>
            @endif
        </div>
    </form>

    <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Nama</th>
                        <th class="px-4 py-3.5">Email</th>
                        <th class="px-4 py-3.5">Role</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $account)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5 font-semibold text-primary-950">
                                {{ $account->name }}
                                @if (auth()->id() === $account->id)
                                    <span class="ml-1.5 rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-medium text-slate-500">Anda</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $account->email }}</td>
                            <td class="px-4 py-3.5">
                                <span @class([
                                    'rounded-full px-2.5 py-0.5 text-xs font-bold uppercase tracking-wider',
                                    'bg-primary-100 text-primary-800' => $account->role === 'admin',
                                    'bg-accent-100 text-accent-700' => $account->role !== 'admin',
                                ])>{{ $account->role }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.users.edit', $account) }}" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:border-primary-800 hover:text-primary-800">Edit</a>
                                    @if (auth()->id() !== $account->id)
                                        <form action="{{ route('admin.users.destroy', $account) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-50">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-sm text-slate-500">Belum ada data pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($users->hasPages())
        <div class="mt-5">{{ $users->links() }}</div>
    @endif
</x-layouts.admin>
