@extends('layouts.app')

@section('title', $service->title.' — '.$site['name'])
@section('description', $service->summary)

@if ($service->image)
    @section('og_image', asset($service->image))
@endif

@section('content')
    <section class="relative isolate overflow-hidden bg-ink text-white">
        <div class="pointer-events-none absolute inset-0 bg-grid-dark opacity-35 [mask-image:radial-gradient(ellipse_at_center,black,transparent_80%)]"></div>
        <div class="pointer-events-none absolute inset-0 bg-noise opacity-[0.05]"></div>
        <div class="pointer-events-none absolute -right-32 top-10 h-[30rem] w-[30rem] rounded-full bg-ice/10 blur-[140px]"></div>

        <div class="shell relative pb-16 pt-32 sm:pb-20 sm:pt-40">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-[11px] text-white/40">
                <a href="{{ route('home') }}" class="transition hover:text-white">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('services.index') }}" class="transition hover:text-white">Services</a>
                <span aria-hidden="true">/</span>
                <span class="text-white/70">{{ $service->title }}</span>
            </nav>

            <div class="mt-10 grid items-center gap-12 lg:grid-cols-[1.05fr_0.95fr] lg:gap-20">
                <div>
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/10 text-ice-bright ring-1 ring-white/10">
                        <x-icon :name="$service->icon" class="h-7 w-7" />
                    </span>

                    <h1 class="mt-6 font-display text-[clamp(2.4rem,5.5vw,4.2rem)] font-extrabold leading-[1.02] tracking-[-0.05em] text-balance">
                        {{ $service->title }}
                    </h1>

                    <p class="mt-5 max-w-xl text-[0.95rem] leading-relaxed text-white/60 sm:text-lg">
                        {{ $service->summary }}
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="{{ route('contact') }}" class="btn btn-primary">
                            Request a quote
                            <x-icon name="arrow-up-right" class="h-4 w-4" />
                        </a>
                        <a href="tel:{{ $site['primary_phone'] }}" class="btn btn-ghost">
                            <x-icon name="phone" class="h-4 w-4" />
                            {{ $site['primary_phone_display'] }}
                        </a>
                    </div>
                </div>

                <div class="relative">
                    <div class="pointer-events-none absolute -inset-4 rounded-[2rem] border border-white/10"></div>

                    @if ($service->image)
                        <div class="relative overflow-hidden rounded-[1.6rem] border border-white/10 bg-white/5 p-1.5 shadow-[0_40px_80px_-40px_rgba(0,0,0,0.9)]">
                            <img
                                src="{{ asset($service->image) }}"
                                alt="{{ $service->title }}"
                                class="aspect-[4/3] w-full rounded-[1.2rem] object-cover"
                            >
                        </div>
                    @else
                        <div class="relative overflow-hidden rounded-[1.6rem] border border-white/10 bg-white/[0.04] p-7 backdrop-blur-sm sm:p-9">
                            <div class="pointer-events-none absolute -right-10 -top-10 text-white/[0.04]">
                                <x-icon :name="$service->icon" class="h-56 w-56" />
                            </div>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-ice-bright">What’s included</p>
                            <ul class="mt-6 space-y-4">
                                @foreach (array_slice($service->features ?? [], 0, 4) as $feature)
                                    <li class="flex gap-3 text-sm leading-relaxed text-white/65">
                                        <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-ice-bright" />
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="section-space bg-white">
        <div class="shell">
            <div class="grid gap-12 lg:grid-cols-[1fr_21rem] lg:gap-16">
                <div>
                    <p class="eyebrow text-ice">
                        <span class="h-px w-8 bg-ice"></span>
                        Service detail
                    </p>
                    <h2 class="display-title mt-4 max-w-2xl text-balance">What we deliver.</h2>

                    <div class="mt-6 max-w-2xl space-y-4 text-sm leading-relaxed text-steel sm:text-[0.95rem]">
                        @if ($service->description)
                            @foreach (preg_split('/\r\n|\r|\n/', $service->description) as $paragraph)
                                @if (trim($paragraph) !== '')
                                    <p>{{ $paragraph }}</p>
                                @endif
                            @endforeach
                        @else
                            <p>{{ $service->summary }}</p>
                        @endif
                    </div>

                    @if (! empty($service->features))
                        <div class="mt-10 grid gap-4 sm:grid-cols-2">
                            @foreach ($service->features as $feature)
                                <div class="flex gap-3 rounded-2xl border border-slate-200 bg-mist/60 p-4">
                                    <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-ice" />
                                    <span class="text-sm leading-relaxed text-slate-600">{{ $feature }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <aside class="lg:sticky lg:top-28 lg:self-start">
                    <div class="rounded-3xl bg-ink p-6 text-white shadow-soft">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-ice-bright">Plan with an engineer</p>
                        <h3 class="mt-2 font-display text-xl font-semibold tracking-[-0.03em]">Discuss your site.</h3>
                        <p class="mt-2 text-xs leading-relaxed text-white/45">
                            Capacity, room size, power and timeline — we’ll help you scope it properly before any commitment.
                        </p>
                        <a href="{{ route('contact') }}" class="btn btn-primary mt-5 w-full">
                            Send an enquiry
                            <x-icon name="arrow-up-right" class="h-4 w-4" />
                        </a>
                        <a href="tel:{{ $site['primary_phone'] }}" class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-full border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                            <x-icon name="phone" class="h-4 w-4 text-ice-bright" />
                            {{ $site['primary_phone_display'] }}
                        </a>
                    </div>

                    @if ($related->isNotEmpty())
                        <div class="mt-6 rounded-3xl border border-slate-200 bg-white p-5 shadow-card">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-400">Related services</p>
                            <ul class="mt-4 space-y-3">
                                @foreach ($related as $item)
                                    <li>
                                        <a href="{{ route('services.show', $item) }}" class="group flex items-center justify-between gap-3 text-sm font-medium text-slate-600 transition hover:text-ice">
                                            {{ $item->title }}
                                            <x-icon name="arrow-up-right" class="h-3.5 w-3.5 text-slate-300 transition group-hover:text-ice" />
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </section>

    @include('partials.cta')
@endsection

@push('schema')
    @php
        $serviceSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $service->title,
            'description' => $service->summary,
            'provider' => [
                '@type' => 'LocalBusiness',
                'name' => $site['legal_name'],
                'telephone' => '+234'.substr($site['primary_phone'], 1),
                'url' => route('home'),
            ],
            'areaServed' => [
                '@type' => 'Country',
                'name' => 'Nigeria',
            ],
        ];
    @endphp

    <script type="application/ld+json">
        {!! json_encode($serviceSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
@endpush
