<section id="home" class="relative isolate overflow-hidden bg-ink text-white">
    <div class="absolute inset-0">
        <video
            class="h-full w-full object-cover opacity-70"
            autoplay
            muted
            loop
            playsinline
            preload="metadata"
            poster="{{ asset($site['hero']['poster']) }}"
            data-hero-video
            aria-hidden="true"
            tabindex="-1"
        >
            <source src="{{ asset($site['hero']['video']) }}" type="video/mp4">
        </video>

        <div class="absolute inset-0 bg-gradient-to-r from-ink via-ink/75 to-ink/15"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-ink via-transparent to-ink/60"></div>
        <div class="absolute inset-0 bg-noise opacity-[0.06] mix-blend-overlay"></div>
        <div class="absolute inset-0 bg-grid-dark opacity-25 [mask-image:radial-gradient(ellipse_at_center,black,transparent_78%)]"></div>
        <div class="absolute -left-24 top-1/3 h-[28rem] w-[28rem] rounded-full bg-ice/15 blur-[140px]"></div>
    </div>

    <div class="shell relative flex min-h-svh flex-col pb-6 pt-24 sm:pt-28">
        <div class="flex flex-1 items-center py-6 sm:py-10">
            <div class="w-full">
                <div class="max-w-4xl">
                    <div class="inline-flex flex-wrap items-center gap-x-3 gap-y-2 rounded-full border border-white/15 bg-white/[0.06] py-2 pl-3 pr-4 text-[10px] font-semibold uppercase tracking-[0.2em] text-white/65 backdrop-blur-md sm:text-[11px]" data-reveal>
                        <span class="relative flex h-5 w-5 items-center justify-center rounded-full bg-ice/20">
                            <span class="absolute h-2 w-2 animate-ping rounded-full bg-ice-bright/70"></span>
                            <span class="h-1.5 w-1.5 rounded-full bg-ice-bright"></span>
                        </span>
                        <span>CAC registered · BN {{ $site['bn'] }}</span>
                        <span class="hidden h-3 w-px bg-white/20 sm:block"></span>
                        <span class="hidden text-white/45 sm:block">Engineering since {{ $site['founded'] }}</span>
                    </div>

                    <h1 class="mt-6 font-display text-[clamp(2.75rem,7.2vw,5.4rem)] font-extrabold leading-[0.95] tracking-[-0.055em] text-balance" data-reveal style="--reveal-delay: 80ms">
                        {{ $site['hero']['line_1'] }}<br>
                        <span class="text-gradient-ice">{{ $site['hero']['line_2'] }}</span>
                    </h1>

                    <p class="mt-6 max-w-2xl text-[0.95rem] leading-relaxed text-white/65 sm:text-lg" data-reveal style="--reveal-delay: 160ms">
                        {{ $site['hero']['description'] }}
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3 sm:gap-4" data-reveal style="--reveal-delay: 240ms">
                        <a href="{{ route('contact') }}" class="btn btn-primary">
                            Request a quote
                            <x-icon name="arrow-up-right" class="h-4 w-4" />
                        </a>

                        <button type="button" data-video-open class="group inline-flex items-center gap-3 rounded-full border border-white/15 bg-white/5 py-1.5 pl-1.5 pr-5 text-sm font-semibold text-white backdrop-blur-md transition hover:border-white/35 hover:bg-white/10">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-ink transition group-hover:bg-ice">
                                <x-icon name="play" class="ml-0.5 h-4 w-4" />
                            </span>
                            Watch the brand film
                            <span class="hidden text-[10px] font-medium uppercase tracking-[0.18em] text-white/35 sm:inline">30 sec</span>
                        </button>
                    </div>

                    <div class="mt-7 flex flex-wrap items-center gap-x-6 gap-y-3 text-[0.78rem] text-white/55" data-reveal style="--reveal-delay: 300ms">
                        <span class="inline-flex items-center gap-2">
                            <x-icon name="check-circle" class="h-4 w-4 text-ice-bright" />
                            Turnkey installation
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <x-icon name="check-circle" class="h-4 w-4 text-ice-bright" />
                            Lagos, Abuja &amp; Ibadan offices
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <x-icon name="check-circle" class="h-4 w-4 text-ice-bright" />
                            Nationwide projects
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-white/10 bg-white/10 shadow-[0_24px_60px_-30px_rgba(0,0,0,0.8)] backdrop-blur-xl sm:mt-6 sm:grid-cols-4" data-reveal style="--reveal-delay: 360ms">
            @foreach ($site['stats'] as $stat)
                <div class="group bg-ink/55 px-4 py-4 transition duration-300 hover:bg-ink/35 sm:px-5 sm:py-5">
                    <p class="font-display text-xl font-bold tracking-tight text-white sm:text-2xl">{{ $stat['value'] }}</p>
                    <p class="mt-1 text-[9px] font-semibold uppercase tracking-[0.18em] text-white/45 sm:text-[10px]">{{ $stat['label'] }}</p>
                    <p class="mt-1 text-[11px] text-white/60 sm:text-xs">{{ $stat['detail'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <div class="pointer-events-none absolute right-8 top-1/2 hidden -translate-y-1/2 items-center gap-4 xl:flex">
        <span class="h-16 w-px bg-gradient-to-b from-transparent via-white/25 to-transparent"></span>
        <span class="[writing-mode:vertical-rl] text-[10px] font-medium uppercase tracking-[0.4em] text-white/35">Lagos · Abuja · Ibadan · Nigeria</span>
    </div>
</section>
