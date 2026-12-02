@extends('layouts.app')

@section('title', 'Purchase '.$book->title.' — '.$site['name'])
@section('description', 'Order '.$book->title.' by '.($book->author ?: $site['name']).'. Enter your email, pay by bank transfer, and receive the PDF by email once payment is confirmed.')

@section('content')
    <section class="relative overflow-hidden bg-ink text-white">
        <div class="pointer-events-none absolute inset-0 bg-grid-dark opacity-35 [mask-image:radial-gradient(ellipse_at_center,black,transparent_80%)]"></div>
        <div class="pointer-events-none absolute inset-0 bg-noise opacity-[0.05]"></div>
        <div class="pointer-events-none absolute -right-32 top-10 h-[30rem] w-[30rem] rounded-full bg-ice/10 blur-[140px]"></div>

        <div class="shell relative pb-16 pt-32 sm:pb-20 sm:pt-40">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-[11px] text-white/40">
                <a href="{{ route('home') }}" class="transition hover:text-white">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('books.index') }}" class="transition hover:text-white">Books</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('books.show', $book) }}" class="transition hover:text-white">{{ $book->title }}</a>
                <span aria-hidden="true">/</span>
                <span class="text-white/70">Purchase</span>
            </nav>

            <div class="mt-10 grid items-start gap-12 lg:grid-cols-[0.8fr_1.2fr] lg:gap-20">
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
                    <p class="eyebrow text-ice-bright">
                        <span class="h-px w-8 bg-ice"></span>
                        Secure purchase
                    </p>

                    <h1 class="mt-5 font-display text-[clamp(2rem,4vw,3.2rem)] font-extrabold leading-[1.05] tracking-[-0.05em] text-balance">
                        {{ $book->title }}
                    </h1>

                    @if ($book->author)
                        <p class="mt-2 text-sm font-semibold uppercase tracking-[0.16em] text-white/45">{{ $book->author }}</p>
                    @endif

                    <div class="mt-5 flex flex-wrap items-center gap-3">
                        <span class="text-lg font-semibold text-ice-bright">{{ $book->formatted_price ?: 'Enquire for pricing' }}</span>
                        <span class="rounded-full border border-white/15 bg-white/5 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.14em] text-white/60">PDF edition · emailed</span>
                    </div>

                    <div class="mt-8 rounded-3xl border border-white/10 bg-white p-6 text-ink shadow-[0_40px_80px_-40px_rgba(0,0,0,0.8)] sm:p-8">
                        <h2 class="font-display text-lg font-semibold tracking-[-0.02em]">Where should we send your book?</h2>
                        <p class="mt-1 text-xs leading-relaxed text-steel">
                            Enter your email address. On the next step you will see the bank account details for payment and your order reference, then upload your payment receipt for approval.
                        </p>

                        <form method="POST" action="{{ route('books.purchase.store', $book) }}" class="mt-6 space-y-4">
                            @csrf

                            <input type="text" name="website" value="" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">

                            <div>
                                <label for="purchase-name" class="form-label">Your name <span class="font-normal text-slate-400">(optional)</span></label>
                                <input id="purchase-name" type="text" name="name" value="{{ old('name') }}" class="form-input" autocomplete="name" placeholder="e.g. Adeola Okafor">
                                @error('name')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="purchase-email" class="form-label">Email address <span class="text-flame">*</span></label>
                                <input id="purchase-email" type="email" name="email" value="{{ old('email') }}" class="form-input" autocomplete="email" placeholder="you@example.com" required>
                                @error('email')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary w-full justify-center">
                                Continue to payment
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </button>
                        </form>

                        <ol class="mt-6 grid gap-3 border-t border-slate-100 pt-5 text-[11px] leading-relaxed text-steel sm:grid-cols-3">
                            <li class="flex gap-2">
                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-frost text-[10px] font-bold text-ice">1</span>
                                Enter your email
                            </li>
                            <li class="flex gap-2">
                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-frost text-[10px] font-bold text-ice">2</span>
                                Pay {{ $book->formatted_price ?: 'the amount' }} to the account shown
                            </li>
                            <li class="flex gap-2">
                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-frost text-[10px] font-bold text-ice">3</span>
                                Receive the PDF by email
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('partials.cta')
@endsection
