@php $compact = $compact ?? false; @endphp

<section @class(['relative section-space overflow-hidden bg-white', 'pt-0' => $compact])>
    <div class="shell relative">
        <div class="grid gap-6 lg:grid-cols-[1fr_21rem] lg:items-end">
            <div>
                <p class="eyebrow text-ice" data-reveal>
                    <span class="h-px w-8 bg-ice"></span>
                    How we work
                </p>
                <h2 class="display-title mt-5 max-w-3xl text-balance" data-reveal style="--reveal-delay: 60ms">
                    From survey to service call.
                </h2>
            </div>
            <p class="max-w-sm text-sm leading-relaxed text-steel" data-reveal style="--reveal-delay: 120ms">
                A clear, four-stage process keeps scope, cost and timing honest — and keeps you informed from day one.
            </p>
        </div>

        <div class="mt-14 grid gap-10 sm:grid-cols-2 lg:grid-cols-4 lg:gap-6">
            @foreach ($site['process'] as $step)
                <div class="relative pt-7" data-reveal style="--reveal-delay: {{ $loop->index * 80 }}ms">
                    <span class="absolute inset-x-0 top-0 h-px bg-slate-200"></span>
                    <span class="absolute left-0 top-0 h-[9px] w-[9px] -translate-y-1/2 rounded-full border-2 border-ice bg-white"></span>
                    <span class="font-display text-[2.6rem] font-extrabold leading-none tracking-[-0.06em] text-slate-200">{{ $step['step'] }}</span>
                    <h3 class="mt-4 font-display text-lg font-semibold tracking-[-0.02em] text-ink">{{ $step['title'] }}</h3>
                    <p class="mt-2.5 text-[0.84rem] leading-relaxed text-steel">{{ $step['text'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-12 flex flex-col gap-4 rounded-2xl border border-slate-200 bg-mist/80 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6" data-reveal>
            <p class="text-sm text-steel">
                <span class="font-semibold text-ink">Still have questions?</span>
                Browse the answers we hear most often.
            </p>
            <a href="{{ route('faq') }}" class="inline-flex shrink-0 items-center gap-2 text-sm font-semibold text-ink transition hover:text-ice">
                Read the FAQ
                <x-icon name="arrow-up-right" class="h-4 w-4" />
            </a>
        </div>
    </div>
</section>
