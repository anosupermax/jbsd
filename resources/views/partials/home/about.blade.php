<section class="relative overflow-hidden bg-ink text-white">
    <div class="pointer-events-none absolute inset-0 bg-grid-dark opacity-40 [mask-image:radial-gradient(ellipse_at_center,black,transparent_82%)]"></div>
    <div class="pointer-events-none absolute inset-0 bg-noise opacity-[0.05]"></div>
    <div class="pointer-events-none absolute -left-40 top-20 h-[34rem] w-[34rem] rounded-full bg-navy-light/60 blur-[150px]"></div>
    <div class="pointer-events-none absolute -right-24 bottom-0 h-[26rem] w-[26rem] rounded-full bg-ice/10 blur-[120px]"></div>

    <div class="shell relative section-space">
        <div class="grid items-center gap-14 lg:grid-cols-[1.1fr_0.9fr] lg:gap-20">
            <div>
                <p class="eyebrow text-ice-bright" data-reveal>
                    <span class="h-px w-8 bg-ice"></span>
                    Who we are
                </p>
                <h2 class="display-title mt-5 max-w-xl text-balance" data-reveal style="--reveal-delay: 60ms">
                    Engineers of cold, comfort and construction.
                </h2>
                <p class="mt-6 max-w-xl text-sm leading-relaxed text-white/60 sm:text-[0.95rem]" data-reveal style="--reveal-delay: 120ms">
                    {{ $site['about']['story_1'] }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4" data-reveal style="--reveal-delay: 180ms">
                    <a href="{{ route('about') }}" class="btn btn-primary">
                        Read our story
                        <x-icon name="arrow-up-right" class="h-4 w-4" />
                    </a>
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-white/70 transition hover:text-white">
                        Talk to an engineer
                        <x-icon name="arrow-up-right" class="h-4 w-4" />
                    </a>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2" data-reveal style="--reveal-delay: 150ms">
                @foreach (array_slice($site['reasons'], 0, 4) as $reason)
                    <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-5 backdrop-blur-sm">
                        <x-icon name="check-circle" class="h-5 w-5 text-ice-bright" />
                        <p class="mt-4 font-display text-sm font-semibold text-white">{{ $reason['title'] }}</p>
                        <p class="mt-1.5 text-xs leading-relaxed text-white/45">{{ $reason['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
