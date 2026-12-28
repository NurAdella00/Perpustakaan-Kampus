<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — Perpustakaan Kampus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-gradient-to-br from-primary-950 via-primary-800 to-blue-900 px-4 py-10">
    <div class="academic-grid-pattern pointer-events-none fixed inset-0 opacity-50"></div>

    <div class="relative w-full max-w-md">
        <div class="overflow-hidden rounded-3xl border border-white/15 bg-white p-7 shadow-2xl sm:p-9">
            <div class="text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-primary-800 text-white shadow-md">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                        <path d="M8 7h8" />
                        <path d="M8 11h5" />
                    </svg>
                </span>
                <h1 class="mt-4 text-xl font-extrabold tracking-tight text-primary-950 sm:text-2xl">
                    Login Panel Admin
                </h1>
                <p class="mt-1 text-sm text-slate-600">
                    Portal Perpustakaan Kampus
                </p>
            </div>

            @if (session('success'))
                <div role="status" class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-800">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="admin@perpus.ac.id"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20 @error('email') border-rose-500 @enderror"
                    >
                    @error('email')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-800">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-800/20 @error('password') border-rose-500 @enderror"
                    >
                    @error('password')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2 text-xs text-slate-600">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-primary-800 focus:ring-primary-800">
                    <span>Ingat saya di perangkat ini</span>
                </label>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-primary-800 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-primary-900"
                >
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="mt-6 border-t border-slate-100 pt-4 text-center">
                <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-500 transition hover:text-primary-800">
                    &larr; Kembali ke Portal Publik
                </a>
            </div>
        </div>
    </div>
</body>
</html>
