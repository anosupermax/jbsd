@extends('layouts.app')

@section('title', 'Our Gallery - Categories - '.$site['name'])
@section('description', 'Browse JBSD International gallery categories - cold rooms, ice block production, climate systems and building works.')

@section('content')
    <section id="gallery" class="relative section-space overflow-hidden bg-white">
        <div class="pointer-events-none absolute -right-32 top-10 h-80 w-80 rounded-full bg-frost blur-3xl"></div>

        <div class="shell relative">
            <div class="grid gap-6 lg:grid-cols-[1fr_21rem] lg:items-end">
                <div>
                    <p class="eyebrow text-ice" data-reveal>
                        <span class="h-px w-8 bg-ice"></span>
                        Our Gallery
                    </p>
                    <h1 class="display-title mt-5 max-w-3xl text-balance" data-reveal style="--reveal-delay: 60ms">
                        Our <span class="text-gradient-navy">Gallery.</span>
                    </h1>
                </div>
                <div data-reveal style="--reveal-delay: 120ms">
                    <p class="max-w-sm text-sm leading-relaxed text-steel">
                        Choose a category to explore the photos and videos from that project.
                    </p>
                </div>
            </div>

            @if (count($albums) > 0)
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($albums as $album)
                        @php
                            $photoCount = count($album['photos']);
                            $videoCount = count($album['videos']);
                            $thumbnail = $album['thumbnail'] ?? $album['cover'] ?? null;
                        @endphp

                        <a
                            href="{{ route('gallery.show', $album['slug']) }}"
                            class="group flex flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-card transition duration-500 hover:-translate-y-1 hover:border-ice/30 hover:shadow-[0_28px_60px_-30px_rgba(0,32,96,0.35)]"
                            data-reveal
                        >
                            <div class="relative aspect-[4/3] overflow-hidden bg-mist">
                                @if ($thumbnail)
                                    <img
                                        src="{{ asset($thumbnail) }}"
                                        alt=""
                                        class="h-full w-full object-cover object-center transition duration-[900ms] group-hover:scale-[1.04]"
                                        loading="lazy"
                                    >
                                @else
                                    <span class="flex h-full w-full items-center justify-center text-ice">
                                        <x-icon name="cube" class="h-12 w-12" />
                                    </span>
                                @endif
                                <span class="absolute right-4 top-4 rounded-full border border-white/20 bg-ink/65 px-3 py-1 text-[9px] font-semibold uppercase tracking-[0.16em] text-white backdrop-blur-md">
                                    {{ $photoCount + $videoCount }} {{ \Illuminate\Support\Str::plural('item', $photoCount + $videoCount) }}
                                </span>
                            </div>

                            <div class="flex flex-1 flex-col p-5 sm:p-6">
                                <h2 class="font-display text-lg font-bold leading-snug tracking-[-0.03em] text-ink transition group-hover:text-ice">
                                    {{ $album['title'] }}
                                </h2>

                                @if ($album['description'])
                                    <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-steel">
                                        {{ $album['description'] }}
                                    </p>
                                @endif

                                <div class="mt-4 flex flex-wrap items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-400">
                                    <span>{{ $photoCount }} {{ \Illuminate\Support\Str::plural('photo', $photoCount) }}</span>
                                    <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                                    <span>{{ $videoCount }} {{ \Illuminate\Support\Str::plural('video', $videoCount) }}</span>
                                </div>

                                <span class="mt-5 inline-flex items-center gap-2 text-xs font-semibold text-ink transition group-hover:text-ice">
                                    Open category
                                    <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="mt-12 rounded-3xl border border-slate-200 bg-white p-8 text-center shadow-card" data-reveal>
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-frost text-ice">
                        <x-icon name="cube" class="h-6 w-6" />
                    </span>
                    <p class="mt-4 font-display text-lg font-semibold text-ink">Photos and videos are being curated.</p>
                    <p class="mt-1 text-sm text-steel">Check back soon, or ask us for references from a similar project.</p>
                    <a href="{{ route('contact') }}" class="btn btn-dark mt-5 !px-4 !py-2.5 !text-xs">Ask for references</a>
                </div>
            @endif
        </div>
    </section>

    @include('partials.cta')
@endsection
