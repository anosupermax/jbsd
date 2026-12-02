@php $headingTag = $headingTag ?? 'h2'; @endphp

<section id="services" class="relative section-space overflow-hidden bg-white">
    <div class="pointer-events-none absolute inset-x-0 top-0 h-80 bg-gradient-to-b from-mist to-transparent"></div>
    <div class="pointer-events-none absolute -right-40 top-40 h-[30rem] w-[30rem] rounded-full bg-frost/70 blur-3xl"></div>

    <div class="shell relative">
        <div class="grid gap-8 lg:grid-cols-[1fr_22rem] lg:items-end">
            <div>
                <p class="eyebrow text-ice" data-reveal>
                    <span class="h-px w-8 bg-ice"></span>
                    Capabilities
                </p>
                <{{ $headingTag }} class="display-title mt-5 max-w-3xl text-balance" data-reveal style="--reveal-delay: 60ms">
                    Built for the cold chain —<br class="hidden sm:block">
                    <span class="text-gradient-navy">and everything around it.</span>
                </{{ $headingTag }}>
            </div>
            <p class="max-w-sm text-sm leading-relaxed text-steel lg:pb-2" data-reveal style="--reveal-delay: 120ms">
                Refrigeration, climate control and fabrication under one roof. We specify what your project actually needs, then build, install and stand behind it.
            </p>
        </div>

        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:mt-16 lg:grid-cols-3">
            @foreach ($site['services'] as $service)
                @php $featured = $loop->first; @endphp

                <article
                    @class([
                        'group relative flex flex-col overflow-hidden rounded-3xl border p-6 transition duration-500 sm:p-7',
                        'border-ink/90 bg-ink text-white shadow-soft hover:-translate-y-1' => $featured,
                        'border-slate-200/80 bg-white shadow-card hover:-translate-y-1 hover:border-ice/30 hover:shadow-soft' => ! $featured,
                    ])
                    data-reveal
                    style="--reveal-delay: {{ min($loop->index * 70, 350) }}ms"
                >
                    @if ($featured)
                        <div class="pointer-events-none absolute -right-12 -top-14 text-white/[0.045]">
                            <x-icon name="snowflake" class="h-56 w-56" />
                        </div>
                        <div class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-ice via-ice-bright to-transparent"></div>
                        <div class="pointer-events-none absolute -bottom-20 -left-16 h-48 w-48 rounded-full bg-ice/20 blur-3xl"></div>
                    @endif

                    <div class="relative flex items-start justify-between gap-4">
                        <span @class([
                            'flex h-12 w-12 items-center justify-center rounded-2xl transition duration-500',
                            'bg-white/10 text-ice-bright ring-1 ring-white/10 group-hover:bg-white/15' => $featured,
                            'bg-frost text-ice group-hover:bg-ice group-hover:text-white' => ! $featured,
                        ])>
                            <x-icon :name="$service['icon']" class="h-6 w-6" />
                        </span>

                        <div class="flex items-center gap-3">
                            @if ($featured)
                                <span class="rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.16em] text-ice-bright">
                                    Flagship
                                </span>
                            @endif
                            <span @class([
                                'font-display text-xs font-semibold tracking-[0.2em]',
                                'text-white/30' => $featured,
                                'text-slate-300' => ! $featured,
                            ])>
                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>
                    </div>

                    <h3 class="relative mt-6 font-display text-xl font-semibold leading-snug tracking-[-0.02em]">
                        {{ $service['title'] }}
                    </h3>

                    <p @class([
                        'relative mt-3 text-[0.84rem] leading-relaxed',
                        'text-white/60' => $featured,
                        'text-steel' => ! $featured,
                    ])>
                        {{ $service['summary'] }}
                    </p>

                    <ul class="relative mt-5 space-y-2.5 border-t pt-5 {{ $featured ? 'border-white/10' : 'border-slate-100' }}">
                        @foreach ($service['features'] as $feature)
                            <li @class([
                                'flex gap-2.5 text-[0.79rem] leading-snug',
                                'text-white/65' => $featured,
                                'text-slate-600' => ! $featured,
                            ])>
                                <x-icon
                                    name="check"
                                    :class="$featured ? 'mt-0.5 h-4 w-4 shrink-0 text-ice-bright' : 'mt-0.5 h-4 w-4 shrink-0 text-ice'"
                                />
                                {{ $feature }}
                            </li>
                        @endforeach
                    </ul>

                    <div class="relative mt-auto flex items-center justify-between gap-4 pt-7">
                        <a href="{{ route('services.show', $service['slug']) }}" @class([
                            'inline-flex items-center gap-2 text-[0.82rem] font-semibold transition',
                            'text-white hover:text-ice-bright' => $featured,
                            'text-ink group-hover:text-ice' => ! $featured,
                        ])>
                            View service
                            <x-icon name="arrow-up-right" class="h-4 w-4 transition duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" />
                        </a>
                        <a href="{{ route('contact') }}" @class([
                            'text-[11px] font-medium underline-offset-4 transition hover:underline',
                            'text-white/45 hover:text-white' => $featured,
                            'text-slate-400 hover:text-ink' => ! $featured,
                        ])>
                            Enquire
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-6 flex flex-col gap-4 rounded-2xl border border-slate-200 bg-mist/80 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6" data-reveal>
            <p class="text-sm text-steel">
                <span class="font-semibold text-ink">System already down?</span>
                Speak to an engineer about urgent repairs and maintenance.
            </p>
            <a href="tel:{{ $site['primary_phone'] }}" class="inline-flex shrink-0 items-center gap-2 text-sm font-semibold text-ink transition hover:text-ice">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-ink text-white">
                    <x-icon name="phone" class="h-3.5 w-3.5" />
                </span>
                {{ $site['primary_phone_display'] }}
                <x-icon name="arrow-up-right" class="h-4 w-4" />
            </a>
        </div>
    </div>
</section>
