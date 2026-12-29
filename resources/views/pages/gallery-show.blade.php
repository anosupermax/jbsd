@extends('layouts.app')

@section('title', $category['title'].' - Our Gallery - '.$site['name'])
@section('description', $category['description'] ?: 'Browse photos and videos from '.$category['title'].' by JBSD International.')

@section('content')
    <section id="gallery" class="relative section-space overflow-hidden bg-white">
        <div class="pointer-events-none absolute -right-32 top-10 h-80 w-80 rounded-full bg-frost blur-3xl"></div>

        <div class="shell relative">
            <a href="{{ route('gallery') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-400 transition hover:text-ink">
                <x-icon name="arrow-left" class="h-3.5 w-3.5" />
                All categories
            </a>

            <div class="mt-5 grid gap-6 lg:grid-cols-[1fr_21rem] lg:items-end">
                <div>
                    <p class="eyebrow text-ice" data-reveal>
                        <span class="h-px w-8 bg-ice"></span>
                        Our Gallery
                    </p>
                    <h1 class="display-title mt-5 max-w-3xl text-balance" data-reveal style="--reveal-delay: 60ms">
                        {{ $category['title'] }}
                    </h1>
                </div>
                <div data-reveal style="--reveal-delay: 120ms">
                    @if ($category['description'])
                        <p class="max-w-sm text-sm leading-relaxed text-steel">{{ $category['description'] }}</p>
                    @endif
                    <p class="mt-3 text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">
                        {{ count($category['photos']) }} {{ \Illuminate\Support\Str::plural('photo', count($category['photos'])) }}
                        <span class="px-1 text-slate-300">&middot;</span>
                        {{ count($category['videos']) }} {{ \Illuminate\Support\Str::plural('video', count($category['videos'])) }}
                    </p>
                </div>
            </div>

            <div class="mt-9 flex flex-wrap gap-2" role="tablist" aria-label="Media type" data-reveal>
                <a
                    href="{{ route('gallery.show', ['album' => $category['slug'], 'type' => 'image']) }}"
                    role="tab"
                    aria-selected="{{ $type === 'image' ? 'true' : 'false' }}"
                    class="album-filter {{ $type === 'image' ? 'is-active' : '' }}"
                >
                    <x-icon name="image" class="h-3.5 w-3.5" />
                    Images
                    <span class="album-filter-count">{{ count($category['photos']) }}</span>
                </a>
                <a
                    href="{{ route('gallery.show', ['album' => $category['slug'], 'type' => 'video']) }}"
                    role="tab"
                    aria-selected="{{ $type === 'video' ? 'true' : 'false' }}"
                    class="album-filter {{ $type === 'video' ? 'is-active' : '' }}"
                >
                    <x-icon name="play" class="h-3.5 w-3.5" />
                    Videos
                    <span class="album-filter-count">{{ count($category['videos']) }}</span>
                </a>
            </div>

            @if ($media->count() > 0)
                <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4" data-reveal>
                    @foreach ($media as $item)
                        @include('partials.gallery-item', [
                            'item' => $item,
                            'categoryTitle' => $category['title'],
                            'categorySlug' => $category['slug'],
                            'showViews' => true,
                        ])
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $media->links('vendor.pagination.gallery') }}
                </div>
            @else
                <div class="mt-10 rounded-3xl border border-slate-200 bg-white p-8 text-center shadow-card" data-reveal>
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-frost text-ice">
                        <x-icon name="{{ $type === 'video' ? 'play' : 'image' }}" class="h-6 w-6" />
                    </span>
                    <p class="mt-4 font-display text-lg font-semibold text-ink">
                        No {{ $type === 'video' ? 'videos' : 'photos' }} in this category yet.
                    </p>
                    <p class="mt-1 text-sm text-steel">
                        Try the {{ $type === 'video' ? 'Images' : 'Videos' }} tab, or check back soon.
                    </p>
                </div>
            @endif
        </div>
    </section>

    @include('partials.cta')
@endsection
