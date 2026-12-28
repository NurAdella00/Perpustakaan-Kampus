@props([
    'book',
    'size' => 'card',
])

@php
    $palette = match ($book->category) {
        'Informatika' => ['bg' => 'from-primary-900 via-primary-800 to-blue-700', 'stripe' => 'bg-accent-500', 'label' => 'INF'],
        'Sistem Informasi' => ['bg' => 'from-slate-900 via-primary-900 to-indigo-700', 'stripe' => 'bg-amber-400', 'label' => 'SIS'],
        'Manajemen' => ['bg' => 'from-emerald-900 via-emerald-800 to-teal-700', 'stripe' => 'bg-amber-400', 'label' => 'MNJ'],
        'Akuntansi' => ['bg' => 'from-amber-900 via-amber-800 to-accent-600', 'stripe' => 'bg-white/90', 'label' => 'AKT'],
        'Hukum' => ['bg' => 'from-rose-950 via-rose-900 to-red-800', 'stripe' => 'bg-amber-400', 'label' => 'HKM'],
        'Sains & Matematika' => ['bg' => 'from-cyan-950 via-sky-900 to-blue-800', 'stripe' => 'bg-amber-300', 'label' => 'SCI'],
        default => ['bg' => 'from-slate-800 via-slate-700 to-primary-900', 'stripe' => 'bg-accent-500', 'label' => 'REF'],
    };

    $imageUrl = \App\Support\MediaStorage::url($book->cover_image);
@endphp

@if ($imageUrl)
    <img
        src="{{ $imageUrl }}"
        alt="Cover buku {{ $book->title }}"
        {{ $attributes->merge(['class' => 'h-full w-full object-cover']) }}
    >
@else
    <div {{ $attributes->merge(['class' => 'relative flex h-full w-full flex-col justify-between overflow-hidden bg-gradient-to-br text-white '.$palette['bg']]) }}>
        {{-- Spine Accent --}}
        <div class="absolute inset-y-0 left-0 w-2 {{ $palette['stripe'] }}"></div>
        <div class="pointer-events-none absolute -right-10 -top-10 h-32 w-32 rounded-full bg-white/10"></div>
        <div class="pointer-events-none absolute -bottom-12 right-6 h-28 w-28 rounded-full bg-white/5"></div>

        <div class="relative flex items-center justify-between {{ $size === 'detail' ? 'p-6 pl-8' : 'p-4 pl-5' }}">
            <span class="rounded-md bg-white/15 px-2 py-0.5 text-[10px] font-bold tracking-widest text-white backdrop-blur-sm">
                {{ $palette['label'] }}
            </span>
            @if ($book->year)
                <span class="text-[11px] font-medium text-white/80">{{ $book->year }}</span>
            @endif
        </div>

        <div class="relative {{ $size === 'detail' ? 'px-8 pb-4' : 'px-5 pb-3' }}">
            <p class="{{ $size === 'detail' ? 'text-2xl leading-snug' : 'text-sm leading-snug line-clamp-3' }} font-bold tracking-tight text-white">
                {{ $book->title }}
            </p>
        </div>

        <div class="relative border-t border-white/15 {{ $size === 'detail' ? 'px-8 py-5' : 'px-5 py-3' }}">
            <p class="{{ $size === 'detail' ? 'text-sm' : 'text-xs' }} truncate font-medium text-white/85">
                {{ $book->author }}
            </p>
            @if ($size === 'detail' && $book->publisher)
                <p class="mt-0.5 truncate text-xs text-white/65">{{ $book->publisher }}</p>
            @endif
        </div>
    </div>
@endif
