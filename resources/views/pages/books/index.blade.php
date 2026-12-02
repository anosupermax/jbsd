@extends('layouts.app')

@section('title', 'Books & Publications — '.$site['name'])
@section('description', $site['books_intro'])

@section('content')
    <section class="relative overflow-hidden bg-mist">
        <div class="pointer-events-none absolute inset-0 bg-grid-light opacity-60 [mask-image:radial-gradient(ellipse_at_top,black,transparent_70%)]"></div>
        <div class="pointer-events-none absolute -right-32 top-16 h-[28rem] w-[28rem] rounded-full bg-frost blur-3xl"></div>

        <div class="shell relative pb-16 pt-32 sm:pb-20 sm:pt-40">
            <div class="grid gap-8 lg:grid-cols-[1fr_22rem] lg:items-end">
                <div>
                    <p class="eyebrow text-ice">
                        <span class="h-px w-8 bg-ice"></span>
                        The library
                    </p>
                    <h1 class="display-title mt-5 max-w-3xl text-balance">
                        Books &amp; <span class="text-gradient-navy">publications.</span>
                    </h1>
                </div>
                <p class="max-w-sm text-sm leading-relaxed text-steel lg:pb-2">
                    {{ $site['books_intro'] }}
                </p>
            </div>

            @if ($books->isNotEmpty())
                <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($books as $book)
                        <a
                            href="{{ route('books.show', $book) }}"
                            class="group flex flex-col overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-card transition duration-500 hover:-translate-y-1 hover:border-ice/30 hover:shadow-soft"
                            data-reveal
                            style="--reveal-delay: {{ min($loop->index * 70, 350) }}ms"
                        >
                            <div class="relative aspect-[4/3] overflow-hidden bg-ink">
                                @if ($book->cover_image)
                                    <img
                                        src="{{ asset($book->cover_image) }}"
                                        alt="{{ $book->title }} cover"
                                        class="h-full w-full object-cover transition duration-[900ms] group-hover:scale-[1.04]"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="flex h-full flex-col justify-between p-6 text-white">
                                        <x-icon name="cube" class="h-8 w-8 text-ice-bright" />
                                        <p class="font-display text-xl font-semibold leading-tight">{{ $book->title }}</p>
                                    </div>
                                @endif
                                @if ($book->is_featured)
                                    <span class="absolute left-4 top-4 rounded-full border border-white/20 bg-ink/60 px-3 py-1.5 text-[9px] font-semibold uppercase tracking-[0.16em] text-white backdrop-blur-md">
                                        Featured
                                    </span>
                                @endif
                            </div>

                            <div class="flex flex-1 flex-col p-6">
                                @if ($book->author)
                                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">{{ $book->author }}</p>
                                @endif
                                <h2 class="mt-2 font-display text-lg font-semibold leading-snug tracking-[-0.02em] text-ink">{{ $book->title }}</h2>
                                @if ($book->description)
                                    <p class="mt-3 line-clamp-3 text-[0.84rem] leading-relaxed text-steel">{{ $book->description }}</p>
                                @endif

                                <div class="mt-auto flex items-center justify-between gap-4 pt-6">
                                    <span class="text-sm font-semibold text-ink">{{ $book->formatted_price ?: 'Enquire' }}</span>
                                    <span class="inline-flex items-center gap-2 text-[0.8rem] font-semibold text-ice">
                                        View book
                                        <x-icon name="arrow-up-right" class="h-4 w-4 transition duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" />
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="mt-14 rounded-3xl border border-slate-200 bg-white p-8 text-center shadow-card sm:p-12" data-reveal>
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-frost text-ice">
                        <x-icon name="cube" class="h-7 w-7" />
                    </span>
                    <h2 class="mt-5 font-display text-xl font-semibold text-ink">Publications are on the way.</h2>
                    <p class="mx-auto mt-3 max-w-md text-sm leading-relaxed text-steel">
                        Our technical guides and field handbooks are being prepared. In the meantime, speak with the team about specifications, drawings or training.
                    </p>
                    <a href="{{ route('contact') }}" class="btn btn-primary mt-6">
                        Ask the team
                        <x-icon name="arrow-up-right" class="h-4 w-4" />
                    </a>
                </div>
            @endif
        </div>
    </section>

    @include('partials.cta')
@endsection
