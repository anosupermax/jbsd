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
                    @if ($item['type'] === 'video')
                        <button
                            type="button"
                            data-video-open
                            data-video-src="{{ $item['url'] }}"
                            data-video-title="{{ $item['title'] }}"
                            data-video-caption="{{ $item['caption'] }}"
                            data-interest-title="{{ $item['title'] }}"
                            data-interest-category="{{ $item['album_title'] }}"
                            data-album-item="{{ $item['album_slug'] }}"
                            class="group relative aspect-[4/5] overflow-hidden rounded-2xl bg-ink text-left shadow-card sm:rounded-3xl"
                            aria-label="Play {{ $item['title'] }} from {{ $item['album_title'] }}"
                        >
                            <video
                                src="{{ $item['url'] }}#t=0.1"
                                muted
                                playsinline
                                preload="metadata"
                                class="absolute inset-0 h-full w-full object-cover transition duration-[900ms] group-hover:scale-[1.06]"
                            ></video>
                            <span class="absolute inset-0 bg-gradient-to-t from-ink/90 via-ink/30 to-transparent"></span>
                            <span class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-ink/50 px-2.5 py-1 text-[8px] font-semibold uppercase tracking-[0.18em] text-ice-bright backdrop-blur-md sm:left-4 sm:top-4 sm:text-[9px]">
                                <x-icon name="play" class="h-3 w-3" />
                                Video
                            </span>
                            <span class="absolute inset-0 flex items-center justify-center">
                                <span class="flex h-12 w-12 items-center justify-center rounded-full bg-white/95 text-ink shadow-xl transition duration-500 group-hover:scale-110 group-hover:bg-ice sm:h-14 sm:w-14">
                                    <x-icon name="play" class="ml-0.5 h-5 w-5" />
                                </span>
                            </span>
                            <span class="absolute inset-x-0 bottom-0 p-4 sm:p-5">
                                <span class="text-[8px] font-semibold uppercase tracking-[0.2em] text-ice-bright sm:text-[9px]">{{ $item['album_title'] }}</span>
                                <span class="mt-1.5 block font-display text-[0.82rem] font-semibold leading-snug text-white sm:text-sm">{{ $item['title'] }}</span>
                            </span>
                        </button>
                    @else
                        <button
                            type="button"
                            data-lightbox
                            data-src="{{ $item['url'] }}"
                            data-title="{{ $item['title'] }}"
                            data-caption="{{ $item['caption'] }}"
                            data-category="{{ $item['album_title'] }}"
                            data-interest-title="{{ $item['title'] }}"
                            data-interest-category="{{ $item['album_title'] }}"
                            data-album-item="{{ $item['album_slug'] }}"
                            class="group relative aspect-[4/5] overflow-hidden rounded-2xl bg-white text-left shadow-card sm:rounded-3xl"
                        >
                            <img
                                src="{{ $item['url'] }}"
                                alt="{{ $item['alt'] }}"
                                class="h-full w-full object-cover object-top transition duration-[900ms] group-hover:scale-[1.06]"
                                loading="lazy"
                            >
                            <span class="absolute inset-0 bg-gradient-to-t from-ink/90 via-ink/20 to-transparent"></span>
                            <span class="absolute inset-x-0 bottom-0 p-4 sm:p-5">
                                <span class="text-[8px] font-semibold uppercase tracking-[0.2em] text-ice-bright sm:text-[9px]">{{ $item['album_title'] }}</span>
                                <span class="mt-1.5 block font-display text-[0.82rem] font-semibold leading-snug text-white sm:text-sm">{{ $item['title'] }}</span>
                            </span>
                            <span class="absolute right-3 top-3 flex h-7 w-7 items-center justify-center rounded-full border border-white/20 bg-ink/40 text-white opacity-0 backdrop-blur-md transition duration-300 group-hover:opacity-100 sm:right-4 sm:top-4">
                                <x-icon name="plus" class="h-3.5 w-3.5" />
                            </span>
                        </button>
                    @endif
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
