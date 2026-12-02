@extends('layouts.app')

@section('title', $book->title.' — Books & Publications — '.$site['name'])
@section('description', \Illuminate\Support\Str::limit(strip_tags($book->description ?? $site['books_intro']), 155))

@if ($book->cover_image)
    @section('og_image', asset($book->cover_image))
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
                <a href="{{ route('books.index') }}" class="transition hover:text-white">Books</a>
                <span aria-hidden="true">/</span>
                <span class="text-white/70">{{ $book->title }}</span>
            </nav>

            <div class="mt-10 grid items-center gap-12 lg:grid-cols-[0.75fr_1.25fr] lg:gap-20">
                <div class="relative mx-auto w-full max-w-xs">
                    <div class="pointer-events-none absolute -inset-4 rounded-[2rem] border border-white/10"></div>
                    <div class="relative overflow-hidden rounded-[1.4rem] border border-white/10 bg-white/5 p-1.5 shadow-[0_40px_80px_-40px_rgba(0,0,0,0.9)]">
                        @if ($book->cover_image)
                            <img src="{{ asset($book->cover_image) }}" alt="{{ $book->title }} cover" class="aspect-[3/4] w-full rounded-[1rem] object-cover">
                        @else
                            <div class="flex aspect-[3/4] flex-col justify-between rounded-[1rem] bg-gradient-to-br from-navy to-ink p-6">
                                <x-icon name="cube" class="h-8 w-8 text-ice-bright" />
                                <div>
                                    <p class="font-display text-2xl font-bold leading-tight">{{ $book->title }}</p>
                                    @if ($book->author)
                                        <p class="mt-2 text-xs text-white/50">{{ $book->author }}</p>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div>
                    @if ($book->author)
                        <p class="eyebrow text-ice-bright">
                            <span class="h-px w-8 bg-ice"></span>
                            {{ $book->author }}
                        </p>
                    @endif

                    <h1 class="mt-5 font-display text-[clamp(2.2rem,5vw,3.8rem)] font-extrabold leading-[1.04] tracking-[-0.05em] text-balance">
                        {{ $book->title }}
                    </h1>

                    @if ($book->formatted_price)
                        <p class="mt-4 text-lg font-semibold text-ice-bright">{{ $book->formatted_price }}</p>
                    @endif

                    @if ($site['registered_address'])
                        <p class="mt-2 text-sm text-white/60">
                            <span class="text-[9px] font-semibold uppercase tracking-[0.18em] text-slate-400">Registered office</span><br>
                            {{ $site['registered_address'] }}
                        </p>
                    @endif

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        @if ($book->pdf)
                            <a href="{{ route('books.purchase', $book) }}" class="btn btn-primary">
                                Purchase this book
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                        @elseif ($book->purchase_url)
                            <a href="{{ $book->purchase_url }}" target="_blank" rel="noopener" class="btn btn-primary">
                                Get the book
                                <x-icon name="arrow-up-right" class="h-4 w-4" />
                            </a>
                        @else
                            <a href="{{ route('contact') }}" class="btn btn-primary">
                                Enquire about this book
                                <x-icon name="arrow-up-right" class="h-4 w-4" />
                            </a>
                        @endif

                        <a href="{{ route('books.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-white/60 transition hover:text-white">
                            <x-icon name="arrow-left" class="h-4 w-4" />
                            All books
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($book->description)
        <section class="section-space bg-white">
            <div class="shell">
                <div class="mx-auto max-w-3xl">
                    <p class="eyebrow text-ice">
                        <span class="h-px w-8 bg-ice"></span>
                        About this publication
                    </p>
                    <div class="mt-6 space-y-4 text-sm leading-relaxed text-steel sm:text-[0.95rem]">
                        @foreach (preg_split('/\r\n|\r|\n/', $book->description) as $paragraph)
                            @if (trim($paragraph) !== '')
                                <p>{{ $paragraph }}</p>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if ($related->isNotEmpty())
        <section class="section-space bg-mist">
            <div class="shell">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="eyebrow text-ice"><span class="h-px w-8 bg-ice"></span> More from the library</p>
                        <h2 class="display-title mt-4">Keep reading.</h2>
                    </div>
                    <a href="{{ route('books.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-ink transition hover:text-ice">
                        All books
                        <x-icon name="arrow-up-right" class="h-4 w-4" />
                    </a>
                </div>

                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <a href="{{ route('books.show', $item) }}" class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-card transition hover:-translate-y-0.5 hover:border-ice/30">
                            <span class="flex h-16 w-12 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-ink text-ice-bright">
                                @if ($item->cover_image)
                                    <img src="{{ asset($item->cover_image) }}" alt="" class="h-full w-full object-cover">
                                @else
                                    <x-icon name="cube" class="h-5 w-5" />
                                @endif
                            </span>
                            <span class="min-w-0">
                                <span class="block font-display text-sm font-semibold leading-snug text-ink">{{ $item->title }}</span>
                                @if ($item->author)
                                    <span class="mt-1 block text-[11px] text-slate-400">{{ $item->author }}</span>
                                @endif
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('partials.cta')
@endsection

@push('schema')
    @php
        $bookSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Book',
            'name' => $book->title,
            'author' => [
                '@type' => 'Person',
                'name' => $book->author ?: $site['legal_name'],
            ],
            'description' => $book->description,
            'publisher' => [
                '@type' => 'Organization',
                'name' => $site['legal_name'],
            ],
        ];

        if ($book->cover_image) {
            $bookSchema['image'] = asset($book->cover_image);
        }
    @endphp

    <script type="application/ld+json">
        {!! json_encode($bookSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
@endpush
