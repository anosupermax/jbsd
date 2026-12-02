@php
    $limit = $limit ?? null;
    $preview = $preview ?? false;
    $headingTag = $headingTag ?? 'h2';
    $faqs = $limit ? array_slice($site['faqs'], 0, $limit) : $site['faqs'];
@endphp

<section id="faq" class="relative section-space overflow-hidden bg-white">
    <div class="pointer-events-none absolute -left-32 top-24 h-96 w-96 rounded-full bg-frost/70 blur-3xl"></div>

    <div class="shell relative">
        <div class="grid gap-10 lg:grid-cols-[0.85fr_1.15fr] lg:gap-20">
            <div>
                <p class="eyebrow text-ice" data-reveal>
                    <span class="h-px w-8 bg-ice"></span>
                    Good to know
                </p>
                <{{ $headingTag }} class="display-title mt-5 max-w-md text-balance" data-reveal style="--reveal-delay: 60ms">
                    Questions, answered.
                </{{ $headingTag }}>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-steel" data-reveal style="--reveal-delay: 120ms">
                    Straight answers on cold rooms, machines, coverage and quotes. If yours isn’t here, ask us directly.
                </p>

                <div class="mt-8 rounded-3xl bg-ink p-6 text-white shadow-soft" data-reveal style="--reveal-delay: 180ms">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-ice-bright">
                            <x-icon name="phone" class="h-5 w-5" />
                        </span>
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-white/40">Speak to us</p>
                            <a href="tel:{{ $site['primary_phone'] }}" class="font-display text-lg font-semibold text-white transition hover:text-ice-bright">{{ $site['primary_phone_display'] }}</a>
                        </div>
                    </div>
                    <p class="mt-4 text-xs leading-relaxed text-white/45">{{ $site['hours'] }} · Lagos · Abuja · Ibadan</p>
                    <a href="{{ route('contact') }}" class="mt-5 inline-flex items-center gap-2 text-xs font-semibold text-ice-bright transition hover:text-white">
                        Send an enquiry
                        <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                    </a>
                </div>
            </div>

            <div>
                <div class="divide-y divide-slate-200 border-y border-slate-200" data-reveal style="--reveal-delay: 100ms">
                    @forelse ($faqs as $faq)
                        <details class="faq-item group" name="faq" @if ($loop->first) open @endif>
                            <summary class="flex items-center justify-between gap-6 py-5">
                                <span class="faq-question font-display text-[0.95rem] font-semibold leading-snug text-slate-600 transition duration-300">
                                    {{ $faq['question'] }}
                                </span>
                                <span class="faq-plus flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 transition duration-300 group-hover:border-ice/40 group-hover:text-ice">
                                    <x-icon name="plus" class="h-4 w-4" />
                                </span>
                            </summary>
                            <div class="pb-5 pr-10 text-[0.84rem] leading-relaxed text-steel">
                                {{ $faq['answer'] }}
                            </div>
                        </details>
                    @empty
                        <p class="py-8 text-sm text-steel">Questions will appear here soon. In the meantime, please contact our team directly.</p>
                    @endforelse
                </div>

                @if ($preview)
                    <a href="{{ route('faq') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-ink transition hover:text-ice">
                        See all questions
                        <x-icon name="arrow-up-right" class="h-4 w-4" />
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
