@php $headingTag = $headingTag ?? 'h2'; @endphp

<section id="work" class="relative section-space overflow-hidden bg-mist">
    <div class="pointer-events-none absolute inset-0 bg-grid-light opacity-60 [mask-image:radial-gradient(ellipse_at_top,black,transparent_70%)]"></div>

    <div class="shell relative">
        <div class="grid gap-6 lg:grid-cols-[1fr_21rem] lg:items-end">
            <div>
                <p class="eyebrow text-ice" data-reveal>
                    <span class="h-px w-8 bg-ice"></span>
                    Inside the work
                </p>
                <{{ $headingTag }} class="display-title mt-5 max-w-3xl text-balance" data-reveal style="--reveal-delay: 60ms">
                    Proof, <span class="text-gradient-navy">from the floor.</span>
                </{{ $headingTag }}>
            </div>
            <div data-reveal style="--reveal-delay: 120ms">
                <p class="max-w-sm text-sm leading-relaxed text-steel">
                    Installations, credentials and our brand film. Tap a tile to take a closer look.
                </p>
                <a href="{{ route('contact') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-ink transition hover:text-ice">
                    Start your project
                    <x-icon name="arrow-up-right" class="h-4 w-4" />
                </a>
            </div>
        </div>

        @if (empty($site['gallery']))
            <div class="mt-12 rounded-3xl border border-slate-200 bg-white p-8 text-center shadow-card" data-reveal>
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-frost text-ice">
                    <x-icon name="cube" class="h-6 w-6" />
                </span>
                <p class="mt-4 font-display text-lg font-semibold text-ink">Project photography is being curated.</p>
                <p class="mt-1 text-sm text-steel">Check back soon, or ask us for references from a similar project.</p>
                <a href="{{ route('contact') }}" class="btn btn-dark mt-5 !px-4 !py-2.5 !text-xs">Ask for references</a>
            </div>
        @else
        <div class="mt-12 grid grid-cols-2 gap-4 lg:grid-cols-4" data-reveal>
            <a
                href="{{ asset($site['brand_film']['video']) }}"
                data-video-open
                class="group relative col-span-2 row-span-2 overflow-hidden rounded-[26px] bg-ink text-left shadow-soft sm:rounded-[32px]"
                aria-label="Play the JBSD brand film"
            >
                <img
                    src="{{ asset($site['brand_film']['poster']) }}"
                    alt="Still from the JBSD International brand film"
                    class="absolute inset-0 h-full w-full object-cover transition duration-[1200ms] group-hover:scale-[1.04]"
                    loading="lazy"
                >
                <span class="absolute inset-0 bg-gradient-to-t from-ink via-ink/55 to-ink/20"></span>
                <span class="absolute inset-0 bg-noise opacity-[0.06] mix-blend-overlay"></span>

                <span class="relative flex h-full min-h-[430px] flex-col justify-between p-6 sm:min-h-[520px] sm:p-8 lg:min-h-[600px]">
                    <span class="flex items-center justify-between gap-3">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[9px] font-semibold uppercase tracking-[0.18em] text-white backdrop-blur-md">
                            <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-ice-bright"></span>
                            Brand film
                        </span>
                        <span class="text-[10px] font-medium uppercase tracking-[0.2em] text-white/50">30 seconds</span>
                    </span>

                    <span class="flex flex-col items-start">
                        <span class="flex h-14 w-14 items-center justify-center rounded-full bg-white text-ink shadow-xl transition duration-500 group-hover:scale-110 group-hover:bg-ice sm:h-16 sm:w-16">
                            <x-icon name="play" class="ml-1 h-5 w-5" />
                        </span>
                        <span class="mt-5 max-w-md font-display text-2xl font-semibold leading-tight tracking-[-0.03em] text-white sm:text-3xl">
                            Precision, in motion.
                        </span>
                        <span class="mt-3 inline-flex items-center gap-2 text-[0.78rem] font-medium text-white/55">
                            Play the brand film with sound
                            <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                        </span>
                    </span>
                </span>
            </a>

            @foreach (array_slice($site['gallery'], 1, 4) as $item)
                <a
                    href="{{ asset($item['image']) }}"
                    data-lightbox
                    data-src="{{ asset($item['image']) }}"
                    data-title="{{ $item['title'] }}"
                    data-caption="{{ $item['caption'] }}"
                    data-category="{{ $item['category'] }}"
                    class="group relative aspect-[4/3] overflow-hidden rounded-2xl bg-slate-200 text-left shadow-card sm:rounded-3xl"
                >
                    <img
                        src="{{ asset($item['image']) }}"
                        alt="{{ $item['alt'] }}"
                        class="h-full w-full object-cover object-top transition duration-[900ms] group-hover:scale-[1.06]"
                        loading="lazy"
                    >
                    <span class="absolute inset-0 bg-gradient-to-t from-ink/90 via-ink/20 to-transparent opacity-80 transition duration-500 group-hover:opacity-95"></span>
                    <span class="absolute inset-x-0 bottom-0 p-4 sm:p-5">
                        <span class="text-[8px] font-semibold uppercase tracking-[0.2em] text-ice-bright sm:text-[9px]">{{ $item['category'] }}</span>
                        <span class="mt-1.5 block font-display text-[0.82rem] font-semibold leading-snug text-white sm:text-sm">{{ $item['title'] }}</span>
                    </span>
                    <span class="absolute right-3 top-3 flex h-7 w-7 items-center justify-center rounded-full border border-white/20 bg-ink/40 text-white opacity-0 backdrop-blur-md transition duration-300 group-hover:opacity-100 sm:right-4 sm:top-4">
                        <x-icon name="plus" class="h-3.5 w-3.5" />
                    </span>
                </a>
            @endforeach
        </div>

        <div class="mt-4 grid gap-4 sm:grid-cols-3" data-reveal>
            @foreach (array_merge([$site['gallery'][0]], array_slice($site['gallery'], 5)) as $item)
                <a
                    href="{{ asset($item['image']) }}"
                    data-lightbox
                    data-src="{{ asset($item['image']) }}"
                    data-title="{{ $item['title'] }}"
                    data-caption="{{ $item['caption'] }}"
                    data-category="{{ $item['category'] }}"
                    class="group relative aspect-[4/3] overflow-hidden rounded-2xl bg-white text-left shadow-card sm:rounded-3xl"
                >
                    <img
                        src="{{ asset($item['image']) }}"
                        alt="{{ $item['alt'] }}"
                        class="h-full w-full object-cover object-top transition duration-[900ms] group-hover:scale-[1.05]"
                        loading="lazy"
                    >
                    <span class="absolute inset-0 bg-gradient-to-t from-ink/90 via-ink/35 to-transparent"></span>
                    <span class="absolute inset-x-0 bottom-0 flex flex-col justify-end p-5 sm:p-6">
                        <span class="text-[9px] font-semibold uppercase tracking-[0.2em] text-ice-bright">{{ $item['category'] }}</span>
                        <span class="mt-1.5 font-display text-sm font-semibold leading-snug text-white sm:text-base">{{ $item['title'] }}</span>
                        <span class="mt-1 hidden text-xs text-white/50 sm:block">{{ $item['caption'] }}</span>
                    </span>
                    <span class="absolute right-4 top-4 flex h-8 w-8 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white backdrop-blur-md transition duration-300 group-hover:bg-white group-hover:text-ink">
                        <x-icon name="plus" class="h-4 w-4" />
                    </span>
                </a>
            @endforeach
        </div>
        @endif

        <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between" data-reveal>
            <p class="text-xs text-steel">Installation imagery, credentials and the JBSD brand film.</p>
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-ink transition hover:text-ice">
                Planning something similar?
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-ink text-white">
                    <x-icon name="arrow-up-right" class="h-4 w-4" />
                </span>
            </a>
        </div>
    </div>
</section>
