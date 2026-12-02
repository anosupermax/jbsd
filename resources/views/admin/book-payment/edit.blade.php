@extends('admin.layouts.app')

@section('title', 'Book payment details')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-400">Books</p>
            <h2 class="mt-1 font-display text-2xl font-bold tracking-[-0.04em] text-ink">Payment details</h2>
            <p class="mt-1 max-w-xl text-sm text-steel">These bank details appear on the purchase page after a buyer enters their email. Buyers use the order reference as their transfer description.</p>
        </div>
        <a href="{{ route('admin.book-orders.index') }}" class="btn btn-light shrink-0 !border !border-slate-200 !px-4 !py-2.5 !text-xs">
            View orders
            <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
        </a>
    </div>

    <form method="POST" action="{{ route('admin.book-payment.update') }}" class="mt-8 max-w-3xl">
        @csrf
        @method('PUT')

        <div class="grid gap-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-card sm:grid-cols-2 sm:p-6">
            @foreach ($fields as $field)
                @include('admin.partials.field', [
                    'field' => $field,
                    'value' => $values[$field['key']] ?? null,
                ])
            @endforeach
        </div>

        <div class="mt-5 flex flex-wrap items-center gap-3">
            <button type="submit" class="btn btn-dark !px-5 !py-3 !text-xs">
                Save payment details
                <x-icon name="check" class="h-4 w-4" />
            </button>
            <a href="{{ route('admin.book-orders.index') }}" class="text-xs font-semibold text-slate-400 transition hover:text-ink">Cancel</a>
        </div>
    </form>

    <div class="mt-8 max-w-3xl rounded-2xl border border-slate-200 bg-frost/50 p-5">
        <p class="text-xs font-semibold text-ink">How the purchase flow works</p>
        <ol class="mt-2 list-inside list-decimal space-y-1 text-[11px] leading-relaxed text-steel">
            <li>A buyer opens a book, clicks “Purchase this book”, and enters their email.</li>
            <li>They see these bank details plus their unique order reference on the confirmation page.</li>
            <li>You verify the transfer in your bank account, then click “Approve” on the order.</li>
            <li>The book PDF is emailed to the buyer automatically.</li>
        </ol>
    </div>
@endsection
