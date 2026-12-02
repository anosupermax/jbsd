@extends('layouts.app')

@section('title', 'Order '.$order->reference.' — '.$book->title.' — '.$site['name'])
@section('description', 'Complete your payment for '.$book->title.' using the bank details below, then we will email your copy once payment is confirmed.')

@section('content')
    <section class="relative overflow-hidden bg-mist">
        <div class="pointer-events-none absolute inset-0 bg-grid-light opacity-60 [mask-image:radial-gradient(ellipse_at_top,black,transparent_70%)]"></div>
        <div class="pointer-events-none absolute -right-32 top-16 h-[28rem] w-[28rem] rounded-full bg-frost blur-3xl"></div>

        <div class="shell relative pb-16 pt-32 sm:pb-20 sm:pt-40">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-[11px] text-slate-400">
                <a href="{{ route('home') }}" class="transition hover:text-ink">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('books.index') }}" class="transition hover:text-ink">Books</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('books.show', $book) }}" class="transition hover:text-ink">{{ $book->title }}</a>
                <span aria-hidden="true">/</span>
                <span class="text-ink/70">Order</span>
            </nav>

            <div class="mt-10 grid items-start gap-10 lg:grid-cols-[1fr_24rem] lg:gap-16">
                <div>
                    @if ($order->isPending())
                        <p class="eyebrow text-ice">
                            <span class="h-px w-8 bg-ice"></span>
                            Payment pending
                        </p>
                        <h1 class="display-title mt-5 max-w-2xl text-balance">Complete your payment.</h1>
                        <p class="mt-4 max-w-xl text-sm leading-relaxed text-steel">
                            Thank you{{ $order->name ? ', '.$order->name : '' }}. Your order for <strong class="text-ink">{{ $book->title }}</strong> has been received.
                            Transfer the amount below using your order reference, and we will email your copy to
                            <strong class="text-ink">{{ $order->email }}</strong> as soon as payment is confirmed.
                        </p>
                    @elseif ($order->isApproved())
                        <p class="eyebrow text-ice">
                            <span class="h-px w-8 bg-ice"></span>
                            Payment confirmed
                        </p>
                        <h1 class="display-title mt-5 max-w-2xl text-balance">Your book is on its way.</h1>
                        <p class="mt-4 max-w-xl text-sm leading-relaxed text-steel">
                            Payment for <strong class="text-ink">{{ $book->title }}</strong> has been confirmed and the PDF has been emailed to
                            <strong class="text-ink">{{ $order->email }}</strong>.
                            If you do not see it within a few minutes, check your spam or promotions folder.
                        </p>
                    @else
                        <p class="eyebrow text-flame">
                            <span class="h-px w-8 bg-flame"></span>
                            Payment not confirmed
                        </p>
                        <h1 class="display-title mt-5 max-w-2xl text-balance">We couldn’t confirm this payment.</h1>
                        <p class="mt-4 max-w-xl text-sm leading-relaxed text-steel">
                            We were unable to match a payment to order <strong class="text-ink">{{ $order->reference }}</strong>.
                            Please contact the team with your transfer receipt so we can complete your order.
                        </p>
                    @endif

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

                    @if ($order->isPending())
                        <div class="mt-8">
                            <a href="{{ route('books.show', $book) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-ink transition hover:text-ice">
                                <x-icon name="arrow-left" class="h-4 w-4" />
                                Back to book
                            </a>
                        </div>
                    @elseif ($order->isApproved())
                        <div class="mt-8 flex flex-wrap gap-3">
                            <a href="{{ route('books.index') }}" class="btn btn-primary">
                                Browse more books
                                <x-icon name="arrow-up-right" class="h-4 w-4" />
                            </a>
                            <a href="{{ route('contact') }}" class="btn btn-light !border !border-slate-200">
                                Contact the team
                            </a>
                        </div>
                    @else
                        <div class="mt-8 flex flex-wrap gap-3">
                            <a href="{{ route('contact') }}" class="btn btn-primary">
                                Contact the team
                                <x-icon name="arrow-up-right" class="h-4 w-4" />
                            </a>
                            <a href="{{ route('books.show', $book) }}" class="btn btn-light !border !border-slate-200">Back to book</a>
                        </div>
                    @endif
                </div>

                <aside class="rounded-3xl border border-slate-200 bg-white p-6 shadow-card sm:p-7">
                    @if ($order->isPending())
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="font-display text-base font-semibold text-ink">Pay to this account</h2>
                            <span class="rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.12em] text-amber-700">Pending</span>
                        </div>

                        @if ($site['payment']['account_number'] || $site['payment']['bank_name'])
                            <dl class="mt-5 space-y-4">
                                @if ($site['payment']['bank_name'])
                                    <div>
                                        <dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-400">Bank</dt>
                                        <dd class="mt-1 text-sm font-semibold text-ink">{{ $site['payment']['bank_name'] }}</dd>
                                    </div>
                                @endif
                                @if ($site['payment']['account_name'])
                                    <div>
                                        <dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-400">Account name</dt>
                                        <dd class="mt-1 text-sm font-semibold text-ink">{{ $site['payment']['account_name'] }}</dd>
                                    </div>
                                @endif
                                @if ($site['payment']['account_number'])
                                    <div>
                                        <dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-400">Account number</dt>
                                        <dd class="mt-1 flex items-center gap-2">
                                            <span id="account-number" class="font-mono text-xl font-bold tracking-[0.08em] text-ink">{{ $site['payment']['account_number'] }}</span>
                                            <button type="button" data-copy-target="account-number" class="rounded-full border border-slate-200 px-2.5 py-1 text-[10px] font-semibold text-slate-500 transition hover:border-ice hover:text-ice">Copy</button>
                                        </dd>
                                    </div>
                                @endif
                                <div>
                                    <dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-400">Amount</dt>
                                    <dd class="mt-1 text-sm font-semibold text-ink">{{ $order->formatted_amount ?: $book->formatted_price ?: 'Contact us for the amount' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-400">Transfer description</dt>
                                    <dd class="mt-1 font-mono text-sm font-semibold text-ice">{{ $order->reference }}</dd>
                                </div>
                            </dl>

                            @if ($site['payment']['instructions'])
                                <p class="mt-5 border-t border-slate-100 pt-4 text-[11px] leading-relaxed text-steel">
                                    {{ $site['payment']['instructions'] }}
                                </p>
                            @endif

                            <p class="mt-4 rounded-xl bg-frost/70 p-3 text-[11px] leading-relaxed text-ice">
                                After payment, upload your receipt below so the team can verify your transfer and email the PDF to you. This usually happens during business hours.
                            </p>

                            <form method="POST" action="{{ route('books.purchase.proof', [$book, $order->reference]) }}" enctype="multipart/form-data" class="mt-5 border-t border-slate-100 pt-4">
                                @csrf

                                @if (session('status'))
                                    <p class="mb-3 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-[11px] leading-relaxed text-emerald-700">{{ session('status') }}</p>
                                @endif

                                <label for="payment-proof" class="form-label">Payment proof</label>
                                <input id="payment-proof" type="file" name="payment_proof" class="form-input !py-2.5 text-xs" accept="image/*,application/pdf" required>
                                <p class="mt-1.5 text-[11px] leading-relaxed text-slate-400">
                                    @if ($order->payment_proof)
                                        A receipt has already been uploaded. Upload a new file to replace it.
                                    @else
                                        Upload a photo or PDF of your bank transfer receipt.
                                    @endif
                                </p>
                                @error('payment_proof')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror

                                <button type="submit" class="btn btn-primary mt-3 w-full justify-center">
                                    {{ $order->payment_proof ? 'Replace receipt' : 'Upload payment proof' }}
                                    <x-icon name="arrow-up-right" class="h-4 w-4" />
                                </button>
                            </form>
                        @else
                            <p class="mt-4 text-sm leading-relaxed text-steel">
                                Payment account details are being updated. Please contact the team to complete this order, quoting your reference
                                <strong class="text-ink">{{ $order->reference }}</strong>.
                            </p>
                            <a href="{{ route('contact') }}" class="btn btn-primary mt-5 w-full justify-center">
                                Contact the team
                                <x-icon name="arrow-up-right" class="h-4 w-4" />
                            </a>
                        @endif
                    @elseif ($order->isApproved())
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="font-display text-base font-semibold text-ink">Order complete</h2>
                            <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.12em] text-emerald-700">Emailed</span>
                        </div>
                        <p class="mt-4 text-sm leading-relaxed text-steel">
                            The PDF edition of <strong class="text-ink">{{ $book->title }}</strong> was sent to:
                        </p>
                        <p class="mt-2 break-all rounded-xl bg-frost/70 p-3 text-sm font-semibold text-ice">{{ $order->email }}</p>
                        <p class="mt-4 text-[11px] leading-relaxed text-slate-400">
                            Keep your order reference for your records: {{ $order->reference }}
                        </p>
                    @else
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="font-display text-base font-semibold text-ink">Order status</h2>
                            <span class="rounded-full border border-red-200 bg-red-50 px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.12em] text-red-600">Rejected</span>
                        </div>
                        <p class="mt-4 text-sm leading-relaxed text-steel">
                            We couldn’t verify a transfer for reference <strong class="text-ink">{{ $order->reference }}</strong>.
                            Send us your receipt and we will sort it out.
                        </p>
                        <a href="{{ route('contact') }}" class="btn btn-primary mt-5 w-full justify-center">
                            Send your receipt
                            <x-icon name="arrow-up-right" class="h-4 w-4" />
                        </a>
                    @endif
                </aside>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('[data-copy-target]').forEach(function (button) {
            button.addEventListener('click', function () {
                var target = document.getElementById(button.dataset.copyTarget);
                if (!target) return;
                navigator.clipboard.writeText(target.textContent.trim()).then(function () {
                    var original = button.textContent;
                    button.textContent = 'Copied';
                    setTimeout(function () { button.textContent = original; }, 1500);
                });
            });
        });
    </script>
@endpush
