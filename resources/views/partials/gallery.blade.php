@php
    $preview = $preview ?? false;
    $limit = $limit ?? 8;
    $headingTag = $headingTag ?? 'h2';

    $albums = collect($site['albums'] ?? [])
        ->filter(fn (array $album) => ! empty($album['media']))
        ->values();

    if ($albums->isEmpty() && ! empty($site['gallery'])) {
        $albums = collect($site['gallery'])
            ->groupBy('category')
            ->map(function ($projects, string $category) {
                $media = $projects->values()->map(fn (array $project, int $index) => [
                    'id' => $index + 1,
                    'type' => 'image',
                    'path' => $project['image'],
                    'url' => asset($project['image']),
                    'title' => $project['title'],
                    'caption' => $project['caption'] ?? null,
                    'alt' => $project['alt'] ?? $project['title'],
                    'sort_order' => $index + 1,
                ])->all();

                return [
                    'title' => $category,
                    'slug' => \Illuminate\Support\Str::slug($category) ?: 'gallery',
                    'description' => null,
                    'cover' => $projects->first()['image'] ?? null,
                    'media' => $media,
                    'photos' => $media,
                    'videos' => [],
                ];
            })
            ->values();
    }

    $albums = $albums->filter(fn (array $album) => ! empty($album['media']))->values();

    $items = $albums->flatMap(function (array $album) use ($preview) {
        $media = collect($album['media']);

        if ($preview) {
            $media = $media->take(2);
        }

        return $media->map(fn (array $item) => [
            ...$item,
            'album_title' => $album['title'],
            'album_slug' => $album['slug'],
        ]);
    });

    if ($preview) {
        $items = $items->take($limit);
    }

    $totalPhotos = $albums->sum(fn (array $album) => count($album['photos']));
    $totalVideos = $albums->sum(fn (array $album) => count($album['videos']));
    $totalMedia = $totalPhotos + $totalVideos;
    $albumCount = $albums->count();
@endphp

<section id="gallery" class="relative section-space overflow-hidden bg-white">
    <div class="pointer-events-none absolute -right-32 top-10 h-80 w-80 rounded-full bg-frost blur-3xl"></div>

    <div class="shell relative">
        @if (session('interest_status'))
            <div class="mb-8 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800" role="status">
                {{ session('interest_status') }}
            </div>
        @endif

        @if ($errors->has('email') || $errors->has('phone'))
            <div class="mb-8 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700" role="alert">
                {{ $errors->first('email') ?: $errors->first('phone') }}
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-[1fr_21rem] lg:items-end">
            <div>
                <p class="eyebrow text-ice" data-reveal>
                    <span class="h-px w-8 bg-ice"></span>
                    Our Gallery
                </p>
                <{{ $headingTag }} class="display-title mt-5 max-w-3xl text-balance" data-reveal style="--reveal-delay: 60ms">
                    Our <span class="text-gradient-navy">Gallery.</span>
                </{{ $headingTag }}>
            </div>
            <div data-reveal style="--reveal-delay: 120ms">
                <p class="max-w-sm text-sm leading-relaxed text-steel">
                    {{ $preview
                        ? 'A look at our installations, teams and projects — in photos and film. Tap any item to view it and register your interest.'
                        : 'Browse photos and videos from the field. Filter by category, tap a photo to view it full size, or play a video.' }}
                </p>
                @if ($totalMedia > 0)
                    <p class="mt-3 text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">
                        {{ $totalPhotos }} {{ \Illuminate\Support\Str::plural('photo', $totalPhotos) }} · {{ $totalVideos }} {{ \Illuminate\Support\Str::plural('video', $totalVideos) }} across {{ $albumCount }} {{ \Illuminate\Support\Str::plural('category', $albumCount) }}
                    </p>
                @endif
                @if ($preview)
                    <a href="{{ route('gallery') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-ink transition hover:text-ice">
                        View full gallery
                        <x-icon name="arrow-up-right" class="h-4 w-4" />
                    </a>
                @endif
            </div>
        </div>

        @if ($totalMedia > 0)
            @unless ($preview)
                <div class="mt-9 flex flex-wrap gap-2" data-album-filters data-reveal>
                    <button type="button" data-album-filter="all" aria-pressed="true" class="album-filter is-active">
                        All media
                        <span class="album-filter-count">{{ $totalMedia }}</span>
                    </button>
                    @foreach ($albums as $album)
                        <button type="button" data-album-filter="{{ $album['slug'] }}" aria-pressed="false" class="album-filter">
                            {{ $album['title'] }}
                            <span class="album-filter-count">{{ count($album['media']) }}</span>
                        </button>
                    @endforeach
                </div>
            @endunless

            <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4" data-album-grid data-reveal>
                @foreach ($items as $item)
                    @include('partials.gallery-item', [
                        'item' => $item,
                        'categoryTitle' => $item['album_title'],
                        'categorySlug' => $item['album_slug'],
                    ])
                @endforeach
            </div>

            <p data-album-empty class="mt-8 hidden rounded-2xl border border-slate-200 bg-mist/60 p-6 text-center text-sm text-steel">
                No photos or videos in this category yet.
            </p>

            @if ($preview)
                <div class="mt-8 flex justify-center" data-reveal>
                    <a href="{{ route('gallery') }}" class="btn btn-dark">
                        Explore the full gallery
                        <x-icon name="arrow-up-right" class="h-4 w-4" />
                    </a>
                </div>
            @endif
        @else
            <div class="mt-12 rounded-3xl border border-slate-200 bg-white p-8 text-center shadow-card" data-reveal>
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-frost text-ice">
                    <x-icon name="cube" class="h-6 w-6" />
                </span>
                <p class="mt-4 font-display text-lg font-semibold text-ink">Photos and videos are being curated.</p>
                <p class="mt-1 text-sm text-steel">Check back soon, or ask us for references from a similar project.</p>
                <a href="{{ route('contact') }}" class="btn btn-dark mt-5 !px-4 !py-2.5 !text-xs">Ask for references</a>
            </div>
        @endif
    </div>
</section>
