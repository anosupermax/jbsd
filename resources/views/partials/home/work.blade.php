@php
    $previewGallery = array_slice($site['gallery'], 0, 4);
@endphp

<section class="relative section-space overflow-hidden bg-mist">
    <div class="pointer-events-none absolute inset-0 bg-grid-light opacity-60 [mask-image:radial-gradient(ellipse_at_top,black,transparent_70%)]"></div>

    <div class="shell relative">
        <div class="grid gap-6 lg:grid-cols-[1fr_21rem] lg:items-end">
            <div>
                <p class="eyebrow text-ice" data-reveal>
                    <span class="h-px w-8 bg-ice"></span>
                    Selected work
                </p>
                <h2 class="display-title mt-5 max-w-3xl text-balance" data-reveal style="--reveal-delay: 60ms">
                    Proof, <span class="text-gradient-navy">from the floor.</span>
                </h2>
            </div>
            <div data-reveal style="--reveal-delay: 120ms">
                <p class="max-w-sm text-sm leading-relaxed text-steel">
                    Installations, credentials and moments from the field.
                </p>
                <a href="{{ route('work') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-ink transition hover:text-ice">
                    View all work
                    <x-icon name="arrow-up-right" class="h-4 w-4" />
                </a>
            </div>
        </div>

        @if ($previewGallery)
            <div class="mt-12 grid grid-cols-2 gap-4 lg:grid-cols-4" data-reveal>
                @foreach ($previewGallery as $item)
                    <a
                        href="{{ asset($item['image']) }}"
                        data-lightbox
                        data-src="{{ asset($item['image']) }}"
                        data-title="{{ $item['title'] }}"
                        data-caption="{{ $item['caption'] }}"
                        data-category="{{ $item['category'] }}"
                        class="group relative aspect-[4/5] overflow-hidden rounded-2xl bg-white text-left shadow-card sm:rounded-3xl"
                    >
                        <img
                            src="{{ asset($item['image']) }}"
                            alt="{{ $item['alt'] }}"
                            class="h-full w-full object-cover object-top transition duration-[900ms] group-hover:scale-[1.06]"
                            loading="lazy"
                        >
                        <span class="absolute inset-0 bg-gradient-to-t from-ink/90 via-ink/25 to-transparent"></span>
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
        @else
            <p class="mt-12 rounded-2xl border border-slate-200 bg-white p-6 text-sm text-steel" data-reveal>
                Project photography is being curated. Check back soon.
            </p>
        @endif
    </div>
</section>
