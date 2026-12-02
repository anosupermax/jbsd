@extends('layouts.app')

@section('title', 'Payment proof received — '.$book->title.' — '.$site['name'])
@section('description', 'We received your payment proof for '.$book->title.'. Our team will verify the transfer and email your copy once confirmed.')

@section('content')
    <section class="relative overflow-hidden bg-mist">
        <div class="pointer-events-none absolute inset-0 bg-grid-light opacity-60 [mask-image:radial-gradient(ellipse_at_top,black,transparent_70%)]"></div>
        <div class="pointer-events-none absolute -right-32 top-16 h-[28rem] w-[28rem] rounded-full bg-emerald-100 blur-3xl"></div>

        <div class="shell relative pb-16 pt-32 sm:pb-20 sm:pt-40">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-[11px] text-slate-400">
                <a href="{{ route('home') }}" class="transition hover:text-ink">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('books.index') }}" class="transition hover:text-ink">Books</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('books.show', $book) }}" class="transition hover:text-ink">{{ $book->title }}</a>
                <span aria-hidden="true">/</span>
                <span class="text-ink/70">Submitted</span>
            </nav>

            <div class="mt-10 grid items-start gap-10 lg:grid-cols-[1fr_24rem] lg:gap-16">
                <div>
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">
                        <x-icon name="check-circle" class="h-6 w-6" />
                    </span>

                    <p class="eyebrow mt-5 text-emerald-700">
                        <span class="h-px w-8 bg-emerald-600"></span>
                        Submission received
                    </p>
                    <h1 class="display-title mt-5 max-w-2xl text-balance">Payment proof received.</h1>
                    <p class="mt-4 max-w-xl text-sm leading-relaxed text-steel">
                        Thank you{{ $order->name ? ', '.$order->name : '' }}. We received your payment proof for
                        <strong class="text-ink">{{ $book->title }}</strong>. Our team will verify the transfer and email your copy to
                        <strong class="text-ink">{{ $order->email }}</strong> once the payment is confirmed.
                    </p>

                    <div class="mt-8 grid gap-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-card sm:grid-cols-2 sm:p-8">
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">Book</p>
                            <p class="mt-1 font-display text-sm font-semibold text-ink">{{ $book->title }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">Order reference</p>
                            <p class="mt-1 font-mono text-sm font-semibold text-ink">{{ $order->reference }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">Amount</p>
                            <p class="mt-1 text-sm font-semibold text-ink">{{ $order->formatted_amount ?: $book->formatted_price ?: 'To be advised' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">Delivery email</p>
                            <p class="mt-1 truncate text-sm font-semibold text-ink">{{ $order->email }}</p>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('books.index') }}" class="btn btn-primary">
                            Browse more books
                            <x-icon name="arrow-up-right" class="h-4 w-4" />
                        </a>
                        <a href="{{ route('books.purchase.status', [$book, $order->reference]) }}" class="btn btn-light !border !border-slate-200">
                            View order status
                        </a>
                    </div>
                </div>

                <aside class="rounded-3xl border border-slate-200 bg-white p-6 shadow-card sm:p-7">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="font-display text-base font-semibold text-ink">What happens next</h2>
                        <span class="rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.12em] text-amber-700">Under review</span>
                    </div>

                    <ol class="mt-5 space-y-4 text-sm leading-relaxed text-steel">
                        <li class="flex gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-frost text-[10px] font-bold text-ice">1</span>
                            We verify your transfer against order <strong class="font-mono text-ink">{{ $order->reference }}</strong>.
                        </li>
                        <li class="flex gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-frost text-[10px] font-bold text-ice">2</span>
                            Once confirmed, the PDF is emailed to <strong class="text-ink">{{ $order->email }}</strong>.
                        </li>
                        <li class="flex gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-frost text-[10px] font-bold text-ice">3</span>
                            Keep your reference for any follow-up with our team.
                        </li>
                    </ol>

                    <p class="mt-5 border-t border-slate-100 pt-4 text-[11px] leading-relaxed text-slate-400">
                        Verification usually happens during business hours: {{ $site['hours'] }}.
                    </p>
                </aside>
            </div>
        </div>
    </section>
@endsection
