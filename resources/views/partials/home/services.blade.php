@php
    $previewServices = array_slice($site['services'], 0, 3);
@endphp

<section class="relative section-space overflow-hidden bg-white">
    <div class="pointer-events-none absolute inset-x-0 top-0 h-80 bg-gradient-to-b from-mist to-transparent"></div>
    <div class="pointer-events-none absolute -right-40 top-40 h-[30rem] w-[30rem] rounded-full bg-frost/70 blur-3xl"></div>

    <div class="shell relative">
        <div class="grid gap-8 lg:grid-cols-[1fr_22rem] lg:items-end">
            <div>
                <p class="eyebrow text-ice" data-reveal>
                    <span class="h-px w-8 bg-ice"></span>
                    What we do
                </p>
                <h2 class="display-title mt-5 max-w-3xl text-balance" data-reveal style="--reveal-delay: 60ms">
                    Engineering for the<br class="hidden sm:block">
                    <span class="text-gradient-navy">cold chain and beyond.</span>
                </h2>
            </div>
            <div data-reveal style="--reveal-delay: 120ms">
                <p class="max-w-sm text-sm leading-relaxed text-steel">
                    Refrigeration, climate control and fabrication under one roof — specified, built and supported by one team.
                </p>
                <a href="{{ route('services.index') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-ink transition hover:text-ice">
                    Explore all services
                    <x-icon name="arrow-up-right" class="h-4 w-4" />
                </a>
            </div>
        </div>

        <div class="mt-12 grid gap-5 md:grid-cols-3">
            @foreach ($previewServices as $service)
                <a
                    href="{{ route('services.show', $service['slug']) }}"
                    class="group relative flex flex-col overflow-hidden rounded-3xl border border-slate-200/80 bg-white p-6 shadow-card transition duration-500 hover:-translate-y-1 hover:border-ice/30 hover:shadow-soft sm:p-7"
                    data-reveal
                    style="--reveal-delay: {{ $loop->index * 80 }}ms"
                >
                    <div class="flex items-start justify-between gap-4">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-frost text-ice transition duration-500 group-hover:bg-ice group-hover:text-white">
                            <x-icon :name="$service['icon']" class="h-6 w-6" />
                        </span>
                        <span class="font-display text-xs font-semibold tracking-[0.2em] text-slate-300">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>

                    <h3 class="mt-6 font-display text-xl font-semibold leading-snug tracking-[-0.02em] text-ink">
                        {{ $service['title'] }}
                    </h3>
                    <p class="mt-3 text-[0.84rem] leading-relaxed text-steel">{{ $service['summary'] }}</p>

                    <span class="mt-auto inline-flex items-center gap-2 pt-7 text-[0.82rem] font-semibold text-ink transition group-hover:text-ice">
                        View service
                        <x-icon name="arrow-up-right" class="h-4 w-4 transition duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" />
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>
