@extends('admin.layouts.app')

@section('title', 'Book orders')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-400">Books</p>
            <h2 class="mt-1 font-display text-2xl font-bold tracking-[-0.04em] text-ink">Book orders</h2>
            <p class="mt-1 max-w-xl text-sm text-steel">Buyers submit their email, pay by bank transfer, and you approve to email the PDF automatically.</p>
        </div>
        <a href="{{ route('admin.resources.index', 'books') }}" class="btn btn-dark shrink-0 !px-4 !py-2.5 !text-xs">
            <x-icon name="bricks" class="h-4 w-4" />
            Manage books
        </a>
    </div>

    <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap gap-2">
            @php
                $tabs = [
                    ['key' => '', 'label' => 'All', 'count' => $counts['all']],
                    ['key' => 'pending', 'label' => 'Pending', 'count' => $counts['pending']],
                    ['key' => 'approved', 'label' => 'Approved', 'count' => $counts['approved']],
                    ['key' => 'rejected', 'label' => 'Rejected', 'count' => $counts['rejected']],
                ];
            @endphp
            @foreach ($tabs as $tab)
                <a
                    href="{{ route('admin.book-orders.index', $tab['key'] ? ['status' => $tab['key']] : []) }}"
                    @class([
                        'inline-flex items-center gap-2 rounded-full border px-3.5 py-2 text-[11px] font-semibold transition',
                        'border-ink bg-ink text-white' => $status === $tab['key'],
                        'border-slate-200 bg-white text-slate-500 hover:border-ice hover:text-ice' => $status !== $tab['key'],
                    ])
                >
                    {{ $tab['label'] }}
                    <span @class([
                        'rounded-full px-1.5 py-0.5 text-[9px]',
                        'bg-white/15 text-white' => $status === $tab['key'],
                        'bg-slate-100 text-slate-500' => $status !== $tab['key'],
                    ])>{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.book-orders.index') }}" class="flex w-full max-w-sm items-center gap-2">
            @if ($status !== '')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <input type="search" name="q" value="{{ $term }}" placeholder="Search reference, email or book…" class="form-input !py-2.5 flex-1 text-xs">
            <button type="submit" class="btn btn-light !border !border-slate-200 !px-4 !py-2.5 !text-xs">Search</button>
        </form>
    </div>

    <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
        @if ($orders->isEmpty())
            <div class="px-6 py-16 text-center">
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-frost text-ice">
                    <x-icon name="mail" class="h-6 w-6" />
                </span>
                <h3 class="mt-4 font-display text-lg font-semibold text-ink">No orders here yet.</h3>
                <p class="mt-1 text-sm text-steel">Orders appear when a buyer submits their email on a book purchase page.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-100 bg-slate-50/70 text-[10px] uppercase tracking-[0.14em] text-slate-400">
                        <tr>
<th class="whitespace-nowrap px-5 py-3 font-semibold">Reference</th>
<th class="whitespace-nowrap px-5 py-3 font-semibold">Book</th>
<th class="whitespace-nowrap px-5 py-3 font-semibold">Buyer</th>
<th class="whitespace-nowrap px-5 py-3 font-semibold">Amount</th>
<th class="whitespace-nowrap px-5 py-3 font-semibold">Proof</th>
<th class="whitespace-nowrap px-5 py-3 font-semibold">Status</th>
<th class="whitespace-nowrap px-5 py-3 font-semibold">Date</th>
<th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($orders as $order)
                            @php
                                $badge = match ($order->status) {
                                    'approved' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                    'rejected' => 'border-red-200 bg-red-50 text-red-600',
                                    default => 'border-amber-200 bg-amber-50 text-amber-700',
                                };
                            @endphp
                            <tr class="transition hover:bg-slate-50">
                                <td class="whitespace-nowrap px-5 py-4 font-mono text-[11px] font-semibold text-ink">{{ $order->reference }}</td>
                                <td class="px-5 py-4">
                                    <p class="max-w-[14rem] truncate font-semibold text-ink">{{ $order->book?->title ?? 'Deleted book' }}</p>
                                    @if ($order->book?->pdf)
                                        <p class="mt-0.5 text-[10px] text-slate-400">PDF attached on approval</p>
                                    @else
                                        <p class="mt-0.5 text-[10px] font-semibold text-red-500">No PDF uploaded</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <p class="max-w-[14rem] truncate text-xs font-semibold text-ink">{{ $order->name ?: '—' }}</p>
                                    <p class="max-w-[14rem] truncate text-[11px] text-slate-400">{{ $order->email }}</p>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-500">{{ $order->formatted_amount ?: '—' }}</td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    @if ($order->payment_proof)
                                        <a href="{{ route('admin.book-orders.proof', $order) }}" class="inline-flex items-center gap-1 text-[11px] font-semibold text-ice transition hover:text-navy">
                                            <x-icon name="file-pdf" class="h-3.5 w-3.5" />
                                            View
                                        </a>
                                    @else
                                        <span class="text-[11px] text-slate-400">Not uploaded</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="rounded-full border px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.1em] {{ $badge }}">{{ $order->status }}</span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-[11px] text-slate-400">{{ $order->created_at->format('d M Y, H:i') }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        @if ($order->status === 'pending')
                                            <form method="POST" action="{{ route('admin.book-orders.approve', $order) }}" onsubmit="return confirm('Approve this order and email the book to {{ $order->email }}?');">
                                                @csrf
                                                <button type="submit" class="inline-flex h-8 items-center rounded-full border border-emerald-200 px-3 text-[11px] font-semibold text-emerald-700 transition hover:bg-emerald-600 hover:text-white">
                                                    Approve
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.book-orders.reject', $order) }}" onsubmit="return confirm('Reject this order?');">
                                                @csrf
                                                <button type="submit" class="inline-flex h-8 items-center rounded-full border border-amber-200 px-3 text-[11px] font-semibold text-amber-700 transition hover:bg-amber-600 hover:text-white">
                                                    Reject
                                                </button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('admin.book-orders.destroy', $order) }}" onsubmit="return confirm('Delete this order? This cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex h-8 items-center rounded-full border border-red-200 px-3 text-[11px] font-semibold text-red-500 transition hover:bg-red-500 hover:text-white">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 px-5 py-4">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

    @if ($errors->any())
        <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
@endsection
