@props([
    'post',
    'aspect' => 'aspect-[16/9]',
])

@php
    $isAnnouncement = $post->type === \App\Models\Post::TYPE_PENGUMUMAN;
    $imageUrl = \App\Support\MediaStorage::url($post->thumbnail);
@endphp

<div {{ $attributes->merge(['class' => "relative w-full overflow-hidden {$aspect}"]) }}>
    @if ($imageUrl)
        <img src="{{ $imageUrl }}" alt="{{ $post->title }}" class="h-full w-full object-cover">
    @else
        <div class="academic-grid-pattern flex h-full w-full items-center justify-center bg-gradient-to-br {{ $isAnnouncement ? 'from-amber-700 via-accent-600 to-amber-500' : 'from-primary-950 via-primary-800 to-blue-700' }} p-6 text-white">
            <div class="flex flex-col items-center gap-2 text-center">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15 backdrop-blur-sm ring-1 ring-white/25">
                    @if ($isAnnouncement)
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                            <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                        </svg>
                    @else
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                            <line x1="16" y1="13" x2="8" y2="13" />
                            <line x1="16" y1="17" x2="8" y2="17" />
                        </svg>
                    @endif
                </span>
                <span class="text-xs font-semibold uppercase tracking-widest text-white/90">
                    {{ $isAnnouncement ? 'Pengumuman Resmi' : 'Berita Perpustakaan' }}
                </span>
            </div>
        </div>
    @endif
</div>
