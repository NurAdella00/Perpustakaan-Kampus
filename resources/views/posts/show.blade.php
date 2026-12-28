@php
    $isAnnouncement = $post->type === \App\Models\Post::TYPE_PENGUMUMAN;
@endphp

<x-layouts.app :title="$post->title" :description="\Illuminate\Support\Str::limit(strip_tags($post->content), 155)">
    <section class="mx-auto max-w-4xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-xs text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-primary-800">Beranda</a>
            <span>/</span>
            <a href="{{ route('posts.index') }}" class="hover:text-primary-800">Berita &amp; Pengumuman</a>
            <span>/</span>
            <span class="max-w-xs truncate font-medium text-primary-800">{{ $post->title }}</span>
        </nav>

        <article class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
            <x-post-thumbnail :post="$post" aspect="aspect-[21/9]" />

            <div class="p-6 sm:p-10">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2.5 text-xs">
                        <span @class([
                            'rounded-full px-3 py-1 font-semibold',
                            'bg-accent-100 text-accent-700' => $isAnnouncement,
                            'bg-primary-50 text-primary-800' => ! $isAnnouncement,
                        ])>
                            {{ $isAnnouncement ? 'Pengumuman' : 'Berita' }}
                        </span>
                        <time class="flex items-center gap-1.5 text-slate-500" datetime="{{ $post->published_at?->toDateString() }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                            {{ $post->published_at?->locale('id')->translatedFormat('d F Y') }}
                        </time>
                    </div>

                    {{-- Copy Link Button --}}
                    <div x-data="{ copied: false }">
                        <button
                            type="button"
                            @click="navigator.clipboard?.writeText(window.location.href).then(() => { copied = true; setTimeout(() => copied = false, 2000); })"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                                <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                            </svg>
                            <span x-show="!copied">Salin Tautan</span>
                            <span x-cloak x-show="copied" class="text-emerald-700">Tersalin!</span>
                        </button>
                    </div>
                </div>

                <h1 class="mt-4 text-2xl font-extrabold leading-tight tracking-tight text-primary-950 sm:text-3xl">
                    {{ $post->title }}
                </h1>

                <div class="mt-6 space-y-4 border-t border-slate-100 pt-6 text-sm leading-relaxed text-slate-700 sm:text-base sm:leading-8">
                    {!! nl2br(e($post->content)) !!}
                </div>

                <div class="mt-8 border-t border-slate-100 pt-6">
                    <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-primary-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-900">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12" /><polyline points="12 19 5 12 12 5" /></svg>
                        <span>Kembali ke Berita &amp; Pengumuman</span>
                    </a>
                </div>
            </div>
        </article>
    </section>

    {{-- Related Posts --}}
    @if ($relatedPosts->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 pb-6 pt-4 sm:px-6 lg:px-8">
            <h2 class="text-xl font-bold text-primary-950">Informasi Lainnya</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($relatedPosts as $related)
                    @php $relAnn = $related->type === \App\Models\Post::TYPE_PENGUMUMAN; @endphp
                    <article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition hover:shadow-md">
                        <a href="{{ route('posts.show', $related) }}" class="block overflow-hidden">
                            <x-post-thumbnail :post="$related" />
                        </a>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-center gap-2 text-xs">
                                <span @class([
                                    'rounded-full px-2.5 py-0.5 font-semibold',
                                    'bg-accent-100 text-accent-700' => $relAnn,
                                    'bg-primary-50 text-primary-800' => ! $relAnn,
                                ])>
                                    {{ $relAnn ? 'Pengumuman' : 'Berita' }}
                                </span>
                                <time class="text-slate-500">{{ $related->published_at?->locale('id')->translatedFormat('d M Y') }}</time>
                            </div>
                            <h3 class="mt-2.5 line-clamp-2 text-sm font-bold text-primary-950 group-hover:text-primary-800">
                                <a href="{{ route('posts.show', $related) }}">{{ $related->title }}</a>
                            </h3>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.app>
