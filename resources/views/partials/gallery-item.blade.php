@php
    $url = $item['url'] ?? asset($item['path']);
@endphp

@if ($item['type'] === 'video')
    <button
        type="button"
        data-video-open
        data-video-src="{{ $url }}"
        data-video-title="{{ $item['title'] }}"
        data-video-caption="{{ $item['caption'] }}"
        data-interest-title="{{ $item['title'] }}"
        data-interest-category="{{ $categoryTitle }}"
        data-album-item="{{ $categorySlug }}"
        @if (array_key_exists('views', $item))
            data-view-url="{{ route('gallery.media.view', $item['id']) }}"
        @endif
        class="group relative aspect-[4/5] overflow-hidden rounded-2xl bg-ink text-left shadow-card sm:rounded-3xl"
        aria-label="Play {{ $item['title'] }} from {{ $categoryTitle }}"
    >
        <video
            src="{{ $url }}#t=0.1"
            muted
            playsinline
            preload="metadata"
            class="absolute inset-0 h-full w-full object-cover transition duration-[900ms] group-hover:scale-[1.06]"
        ></video>
        <span class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-ink/50 px-2.5 py-1 text-[8px] font-semibold uppercase tracking-[0.18em] text-ice-bright backdrop-blur-md sm:left-4 sm:top-4 sm:text-[9px]">
            <x-icon name="play" class="h-3 w-3" />
            Video
        </span>
        <span class="absolute inset-0 flex items-center justify-center">
            <span class="flex h-12 w-12 items-center justify-center rounded-full bg-white/95 text-ink shadow-xl transition duration-500 group-hover:scale-110 group-hover:bg-ice sm:h-14 sm:w-14">
                <x-icon name="play" class="ml-0.5 h-5 w-5" />
            </span>
        </span>
        @if (($showViews ?? false) && array_key_exists('views', $item))
            <span class="pointer-events-none absolute bottom-3 left-3 inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-ink/55 px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.12em] text-white backdrop-blur-md sm:bottom-4 sm:left-4">
                <x-icon name="eye" class="h-3.5 w-3.5" />
                <span data-view-count>{{ number_format($item['views']) }}</span>
            </span>
        @endif
    </button>
@else
    <button
        type="button"
        data-lightbox
        data-src="{{ $url }}"
        data-title="{{ $item['title'] }}"
        data-caption="{{ $item['caption'] }}"
        data-category="{{ $categoryTitle }}"
        data-interest-title="{{ $item['title'] }}"
        data-interest-category="{{ $categoryTitle }}"
        data-album-item="{{ $categorySlug }}"
        @if (array_key_exists('views', $item))
            data-view-url="{{ route('gallery.media.view', $item['id']) }}"
        @endif
        class="group relative aspect-[4/5] overflow-hidden rounded-2xl bg-white text-left shadow-card sm:rounded-3xl"
        aria-label="View gallery photo from {{ $categoryTitle }}"
    >
        <img
            src="{{ $url }}"
            alt=""
            class="h-full w-full object-cover object-top transition duration-[900ms] group-hover:scale-[1.06]"
            loading="lazy"
        >
        <span class="absolute right-3 top-3 flex h-7 w-7 items-center justify-center rounded-full border border-white/20 bg-ink/40 text-white opacity-0 backdrop-blur-md transition duration-300 group-hover:opacity-100 sm:right-4 sm:top-4">
            <x-icon name="plus" class="h-3.5 w-3.5" />
        </span>
        @if (($showViews ?? false) && array_key_exists('views', $item))
            <span class="pointer-events-none absolute bottom-3 left-3 inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-ink/55 px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.12em] text-white backdrop-blur-md sm:bottom-4 sm:left-4">
                <x-icon name="eye" class="h-3.5 w-3.5" />
                <span data-view-count>{{ number_format($item['views']) }}</span>
            </span>
        @endif
    </button>
@endif
