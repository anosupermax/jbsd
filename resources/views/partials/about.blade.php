@php $headingTag = $headingTag ?? 'h2'; @endphp

<section id="about" class="relative section-space overflow-hidden bg-ink text-white">
    <div class="pointer-events-none absolute inset-0 bg-grid-dark opacity-40 [mask-image:radial-gradient(ellipse_at_center,black,transparent_82%)]"></div>
    <div class="pointer-events-none absolute inset-0 bg-noise opacity-[0.05]"></div>
    <div class="pointer-events-none absolute -left-40 top-20 h-[34rem] w-[34rem] rounded-full bg-navy-light/60 blur-[150px]"></div>
    <div class="pointer-events-none absolute -right-24 bottom-0 h-[26rem] w-[26rem] rounded-full bg-ice/10 blur-[120px]"></div>

    <div class="shell relative">
        <div class="grid items-center gap-14 lg:grid-cols-[1.05fr_0.95fr] lg:gap-20">
            <div>
                <p class="eyebrow text-ice-bright" data-reveal>
                    <span class="h-px w-8 bg-ice"></span>
                    Who we are
                </p>

                <{{ $headingTag }} class="display-title mt-5 max-w-xl text-balance" data-reveal style="--reveal-delay: 60ms">
                    Engineers of cold, comfort and construction.
                </{{ $headingTag }}>

                <div class="mt-6 max-w-xl space-y-4 text-sm leading-relaxed text-white/60 sm:text-[0.95rem]" data-reveal style="--reveal-delay: 120ms">
                    <p>{{ $site['about']['story_1'] }}</p>
                    @if ($site['about']['story_2'])
                        <p>{{ $site['about']['story_2'] }}</p>
                    @endif
                </div>

                <div class="mt-8 grid gap-5 sm:grid-cols-2" data-reveal style="--reveal-delay: 180ms">
                    @foreach ($site['reasons'] as $reason)
                        <div class="border-l border-white/10 pl-4">
                            <p class="flex items-center gap-2 font-display text-sm font-semibold text-white">
                                <x-icon name="check-circle" class="h-4 w-4 shrink-0 text-ice-bright" />
                                {{ $reason['title'] }}
                            </p>
                            <p class="mt-1.5 text-xs leading-relaxed text-white/45">{{ $reason['text'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-9 flex flex-wrap items-center gap-4" data-reveal style="--reveal-delay: 240ms">
                    <a href="{{ route('contact') }}" class="btn btn-primary">
                        Talk to an engineer
                        <x-icon name="arrow-up-right" class="h-4 w-4" />
                    </a>
                    <span class="text-[11px] leading-relaxed text-white/35">
                        CAC BN {{ $site['bn'] }}<br>
                        CRBN {{ $site['crbn'] }}
                    </span>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-lg pb-10 sm:pb-14" data-reveal style="--reveal-delay: 150ms">
                <div class="pointer-events-none absolute -inset-6 rounded-[2.5rem] border border-white/10"></div>
                <div class="pointer-events-none absolute inset-0 -rotate-3 rounded-[2rem] border border-dashed border-white/10"></div>

                <div class="relative ml-auto w-[84%] rotate-[-2deg] rounded-[1.4rem] bg-white p-2 shadow-[0_40px_80px_-30px_rgba(0,0,0,0.8)] transition duration-700 hover:rotate-0 sm:p-3">
                    <div class="overflow-hidden rounded-[1rem] bg-white">
                        <img
                            src="{{ asset('media/images/cac-certificate.jpg') }}"
                            alt="JBSD International CAC certificate of registration of business name, BN 2527854"
                            class="aspect-[3/4] w-full object-cover object-top"
                            loading="lazy"
                        >
                    </div>
                    <div class="flex items-center justify-between px-2 pb-0.5 pt-2.5">
                        <span class="text-[8px] font-semibold uppercase tracking-[0.18em] text-slate-400">Certificate of registration</span>
                        <span class="text-[8px] font-semibold uppercase tracking-[0.18em] text-ice">Verified</span>
                    </div>
                </div>

                <div class="absolute left-0 top-8 z-30 flex items-center gap-3 rounded-2xl border border-white/15 bg-ink/80 px-4 py-3 shadow-2xl backdrop-blur-xl sm:-left-4">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-ice/15 text-ice-bright">
                        <x-icon name="shield" class="h-5 w-5" />
                    </span>
                    <span>
                        <span class="block text-[9px] font-semibold uppercase tracking-[0.18em] text-white/40">CAC registered</span>
                        <span class="mt-0.5 block font-display text-sm font-semibold text-white">BN {{ $site['bn'] }}</span>
                    </span>
                </div>

                <div class="absolute -right-2 top-0 z-0 h-24 w-24 rounded-full bg-flame/20 blur-2xl"></div>
            </div>
        </div>

        <div class="mt-16 border-t border-white/10 pt-8 sm:mt-20" data-reveal>
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <p class="text-[10px] font-semibold uppercase tracking-[0.24em] text-white/35">Sectors we serve</p>
                <div class="flex flex-wrap gap-2">
                    @foreach ($site['sectors'] as $sector)
                        <span class="rounded-full border border-white/10 bg-white/[0.04] px-3.5 py-1.5 text-[11px] text-white/55 transition hover:border-ice/30 hover:text-white">
                            {{ $sector }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
