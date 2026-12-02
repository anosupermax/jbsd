<div id="lightbox" data-lightbox-modal class="fixed inset-0 z-[80] hidden items-center justify-center overflow-y-auto bg-ink/95 p-4 backdrop-blur-md sm:p-8" role="dialog" aria-modal="true" aria-label="Project image viewer" aria-hidden="true">
    <button type="button" data-lightbox-close aria-label="Close image viewer" class="absolute right-4 top-4 z-10 flex h-11 w-11 items-center justify-center rounded-full border border-white/15 bg-white/5 text-white transition hover:bg-white/15 sm:right-6 sm:top-6">
        <x-icon name="close" class="h-5 w-5" />
    </button>

    <button type="button" data-lightbox-prev aria-label="Previous image" class="absolute left-2 top-1/2 z-10 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/15 bg-ink/60 text-white backdrop-blur-md transition hover:bg-white/15 sm:left-6">
        <x-icon name="chevron-left" class="h-5 w-5" />
    </button>

    <button type="button" data-lightbox-next aria-label="Next image" class="absolute right-2 top-1/2 z-10 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/15 bg-ink/60 text-white backdrop-blur-md transition hover:bg-white/15 sm:right-6">
        <x-icon name="chevron-right" class="h-5 w-5" />
    </button>

    <figure class="flex max-h-full w-full max-w-4xl flex-col items-center">
        <div class="overflow-hidden rounded-2xl border border-white/10 bg-white/5 p-1 shadow-2xl">
            <img data-lightbox-image alt="" class="max-h-[68svh] w-auto max-w-full rounded-xl object-contain sm:max-h-[72svh]">
        </div>
        <figcaption class="mt-4 flex w-full max-w-3xl flex-col items-center text-center">
            <span data-lightbox-category class="text-[9px] font-semibold uppercase tracking-[0.22em] text-ice-bright"></span>
            <p data-lightbox-title class="mt-1.5 font-display text-sm font-semibold text-white sm:text-base"></p>
            <p data-lightbox-caption class="mt-1 max-w-xl text-[11px] leading-relaxed text-white/45 sm:text-xs"></p>
            <span data-lightbox-count class="mt-3 text-[9px] uppercase tracking-[0.22em] text-white/25"></span>
            @include('partials.interest-form')
        </figcaption>
    </figure>
</div>

<div id="video-modal" data-video-modal class="fixed inset-0 z-[90] hidden items-center justify-center overflow-y-auto bg-ink/95 p-4 backdrop-blur-md sm:p-8" role="dialog" aria-modal="true" aria-label="JBSD brand film" aria-hidden="true">
    <button type="button" data-video-close aria-label="Close video" class="absolute right-4 top-4 z-10 flex h-11 w-11 items-center justify-center rounded-full border border-white/15 bg-white/5 text-white transition hover:bg-white/15 sm:right-6 sm:top-6">
        <x-icon name="close" class="h-5 w-5" />
    </button>

    <div class="w-full max-w-[680px]">
        <div class="overflow-hidden rounded-2xl border border-white/10 bg-black shadow-2xl">
            <video data-video-player controls playsinline preload="none" poster="{{ asset($site['brand_film']['poster']) }}" class="max-h-[74svh] w-full bg-ink object-contain">
                <source data-video-source src="{{ asset($site['brand_film']['video']) }}">
                Your browser does not support the video tag.
            </video>
        </div>
        <div class="mt-4 flex flex-col gap-3 text-white sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p data-video-title class="font-display text-sm font-semibold">{{ $site['brand_film']['title'] }}</p>
                <p data-video-caption class="mt-1 text-xs text-white/40">{{ $site['brand_film']['caption'] }}</p>
            </div>
            <a href="{{ route('contact') }}" data-video-cta class="inline-flex items-center gap-2 text-xs font-semibold text-ice-bright transition hover:text-white">
                Start a project
                <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
            </a>
        </div>
        @include('partials.interest-form')
    </div>
</div>
