@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-400">Overview</p>
            <h2 class="mt-1 font-display text-2xl font-bold tracking-[-0.04em] text-ink">Good to see you, {{ auth()->user()->name }}.</h2>
            <p class="mt-1 text-sm text-steel">Here’s what’s happening across the website.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.book-orders.index') }}" class="btn btn-dark !px-4 !py-2.5 !text-xs">Review orders</a>
            <a href="{{ route('admin.resources.index', 'books') }}" class="btn btn-light !border !border-slate-200 !px-4 !py-2.5 !text-xs">Manage books</a>
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-light !border !border-slate-200 !px-4 !py-2.5 !text-xs">
                View website
                <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
            </a>
        </div>
    </div>

    <div class="mt-8 rounded-2xl border border-slate-200 bg-white p-5 shadow-card sm:p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-frost text-ice">
                    <x-icon name="users" class="h-5 w-5" />
                </span>
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-400">Landing page</p>
                    <h3 class="mt-1 font-display text-lg font-bold tracking-[-0.03em] text-ink">Visitor overview</h3>
                    <p class="mt-1 max-w-lg text-sm text-steel">Each device IP address is counted once per day; repeat visits that day do not add to the total.</p>
                </div>
            </div>
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 text-xs font-semibold text-ice transition hover:text-navy">
                Open landing page
                <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
            </a>
        </div>

        <div class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['label' => 'Total visitors', 'value' => $visitors['total'], 'detail' => 'All-time unique visitors'],
                ['label' => 'Today', 'value' => $visitors['today'], 'detail' => $visitorDates['today']],
                ['label' => 'This month', 'value' => $visitors['month'], 'detail' => $visitorDates['month']],
                ['label' => 'This year', 'value' => $visitors['year'], 'detail' => $visitorDates['year']],
            ] as $visitor)
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                    <p class="font-display text-2xl font-bold tracking-[-0.04em] text-ink">{{ number_format($visitor['value']) }}</p>
                    <p class="mt-1 text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">{{ $visitor['label'] }}</p>
                    <p class="mt-0.5 text-[11px] text-slate-400">{{ $visitor['detail'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @php
            $cards = [
                ['label' => 'Books', 'value' => $counts['books'], 'detail' => 'Publications in library', 'icon' => 'bricks', 'href' => route('admin.resources.index', 'books')],
                ['label' => 'Our Gallery', 'value' => $counts['albums'], 'detail' => 'Categories with photos and videos', 'icon' => 'cube', 'href' => route('admin.albums.index')],
                ['label' => 'Gallery media', 'value' => $counts['gallery_media'], 'detail' => 'Photos and videos uploaded', 'icon' => 'play', 'href' => route('admin.albums.index')],
                ['label' => 'Pending orders', 'value' => $counts['pending_orders'], 'detail' => 'Awaiting payment approval', 'icon' => 'mail', 'href' => route('admin.book-orders.index', ['status' => 'pending'])],
            ];
        @endphp

        @foreach ($cards as $card)
            <a href="{{ $card['href'] }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-card transition hover:-translate-y-0.5 hover:border-ice/30">
                <div class="flex items-start justify-between">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-frost text-ice transition group-hover:bg-ice group-hover:text-white">
                        <x-icon :name="$card['icon']" class="h-5 w-5" />
                    </span>
                    <x-icon name="arrow-up-right" class="h-4 w-4 text-slate-300 transition group-hover:text-ice" />
                </div>
                <p class="mt-5 font-display text-3xl font-bold tracking-[-0.05em] text-ink">{{ $card['value'] }}</p>
                <p class="mt-1 text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">{{ $card['label'] }}</p>
                <p class="mt-1 text-[11px] text-slate-400">{{ $card['detail'] }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-8 rounded-2xl border border-slate-200 bg-white shadow-card p-6">
        <h3 class="font-display text-sm font-semibold text-ink mb-3">Quick actions</h3>
        <p class="text-[11px] text-slate-400 mb-4">Jump straight into the content you update most.</p>

        <div class="grid gap-2 sm:grid-cols-3">
            <a href="{{ route('admin.resources.create', 'books') }}" class="flex items-center gap-3 rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs font-semibold text-slate-600 transition hover:border-ice/30 hover:bg-frost/60 hover:text-ink">
                <x-icon name="bricks" class="h-4 w-4 text-ice" />
                Add a book
            </a>
            <a href="{{ route('admin.albums.create') }}" class="flex items-center gap-3 rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs font-semibold text-slate-600 transition hover:border-ice/30 hover:bg-frost/60 hover:text-ink">
                <x-icon name="cube" class="h-4 w-4 text-ice" />
                Create category
            </a>
            <a href="{{ route('admin.albums.index') }}" class="flex items-center gap-3 rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs font-semibold text-slate-600 transition hover:border-ice/30 hover:bg-frost/60 hover:text-ink">
                <x-icon name="play" class="h-4 w-4 text-ice" />
                Manage Our Gallery
            </a>
            <a href="{{ route('admin.book-orders.index') }}" class="flex items-center gap-3 rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs font-semibold text-slate-600 transition hover:border-ice/30 hover:bg-frost/60 hover:text-ink">
                <x-icon name="mail" class="h-4 w-4 text-ice" />
                Review book orders
            </a>
            <a href="{{ route('admin.book-payment.edit') }}" class="flex items-center gap-3 rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs font-semibold text-slate-600 transition hover:border-ice/30 hover:bg-frost/60 hover:text-ink">
                <x-icon name="wrench" class="h-4 w-4 text-ice" />
                Update payment details
            </a>
        </div>
    </div>
@endsection