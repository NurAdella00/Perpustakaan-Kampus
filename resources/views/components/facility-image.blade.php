@props([
    'facility',
])

@php
    $imageUrl = \App\Support\MediaStorage::url($facility->image);

    $variant = match ($facility->id % 4) {
        1 => 'from-primary-900 via-primary-800 to-blue-700',
        2 => 'from-slate-800 via-primary-900 to-indigo-800',
        3 => 'from-amber-800 via-accent-600 to-amber-500',
        default => 'from-teal-900 via-cyan-800 to-primary-800',
    };
@endphp

<div {{ $attributes->merge(['class' => 'relative aspect-[16/10] w-full overflow-hidden']) }}>
    @if ($imageUrl)
        <img src="{{ $imageUrl }}" alt="{{ $facility->name }}" class="h-full w-full object-cover">
    @else
        <div class="academic-grid-pattern flex h-full w-full flex-col justify-between bg-gradient-to-br {{ $variant }} p-5 text-white">
            <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-white/15 backdrop-blur-sm ring-1 ring-white/25">
                @if (str_contains(strtolower($facility->name), 'komputer') || str_contains(strtolower($facility->name), 'e-library'))
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="3" width="20" height="14" rx="2" ry="2" />
                        <line x1="8" y1="21" x2="16" y2="21" />
                        <line x1="12" y1="17" x2="12" y2="21" />
                    </svg>
                @elseif (str_contains(strtolower($facility->name), 'diskusi'))
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                @elseif (str_contains(strtolower($facility->name), 'loker'))
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                    </svg>
                @else
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                    </svg>
                @endif
            </span>
            <p class="text-sm font-semibold text-white/95">{{ $facility->name }}</p>
        </div>
    @endif
</div>
