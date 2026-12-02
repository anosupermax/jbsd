@extends('admin.layouts.app')

@section('title', 'Enquiries')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-400">Contact form</p>
            <h2 class="mt-1 font-display text-2xl font-bold tracking-[-0.04em] text-ink">Project enquiries</h2>
            <p class="mt-1 text-sm text-steel">Review, annotate and close incoming requests.</p>
        </div>
    </div>

    <div class="mt-6 flex flex-wrap gap-2">
        @foreach ([
            ['key' => '', 'label' => 'All', 'count' => $counts['all']],
            ['key' => 'new', 'label' => 'New', 'count' => $counts['new']],
            ['key' => 'contacted', 'label' => 'Contacted', 'count' => $counts['contacted']],
            ['key' => 'closed', 'label' => 'Closed', 'count' => $counts['closed']],
        ] as $tab)
            <a
                href="{{ route('admin.inquiries.index', $tab['key'] ? ['status' => $tab['key']] : []) }}"
                @class([
                    'inline-flex items-center gap-2 rounded-full border px-3.5 py-2 text-xs font-semibold transition',
                    'border-ink bg-ink text-white' => $status === $tab['key'],
                    'border-slate-200 bg-white text-slate-500 hover:border-ice/40 hover:text-ink' => $status !== $tab['key'],
                ])
            >
                {{ $tab['label'] }}
                <span @class(['rounded-full px-1.5 py-0.5 text-[9px]', 'bg-white/15 text-white' => $status === $tab['key'], 'bg-slate-100 text-slate-500' => $status !== $tab['key']])>{{ $tab['count'] }}</span>
            </a>
        @endforeach
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
        @if ($inquiries->isEmpty())
            <div class="px-6 py-16 text-center">
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-frost text-ice">
                    <x-icon name="mail" class="h-6 w-6" />
                </span>
                <h3 class="mt-4 font-display text-lg font-semibold text-ink">No enquiries here.</h3>
                <p class="mt-1 text-sm text-steel">When someone submits the contact form, it will appear in this list.</p>
            </div>
        @else
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-100 bg-slate-50/70 text-[10px] uppercase tracking-[0.14em] text-slate-400">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Name</th>
                            <th class="px-5 py-3 font-semibold">Service</th>
                            <th class="px-5 py-3 font-semibold">Contact</th>
                            <th class="px-5 py-3 font-semibold">Received</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($inquiries as $inquiry)
                            @php
                                $badge = match ($inquiry->status) {
                                    'contacted' => 'border-amber-200 bg-amber-50 text-amber-700',
                                    'closed' => 'border-slate-200 bg-slate-100 text-slate-500',
                                    default => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                };
                            @endphp
                            <tr class="transition hover:bg-slate-50">
                                <td class="px-5 py-4">
                                    <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="font-semibold text-ink transition hover:text-ice">{{ $inquiry->name }}</a>
                                </td>
                                <td class="px-5 py-4 text-slate-500">{{ $inquiry->service }}</td>
                                <td class="px-5 py-4">
                                    <p class="text-xs text-slate-500">{{ $inquiry->phone }}</p>
                                    @if ($inquiry->email)
                                        <p class="mt-0.5 text-[11px] text-slate-400">{{ $inquiry->email }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-400">{{ $inquiry->created_at->format('d M Y') }}<br>{{ $inquiry->created_at->format('H:i') }}</td>
                                <td class="px-5 py-4">
                                    <span class="rounded-full border px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.12em] {{ $badge }}">{{ $inquiry->status }}</span>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 text-slate-400 transition hover:border-ice hover:text-ice" aria-label="Open enquiry from {{ $inquiry->name }}">
                                        <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="divide-y divide-slate-100 md:hidden">
                @foreach ($inquiries as $inquiry)
                    <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="block px-5 py-4 transition hover:bg-slate-50">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-semibold text-ink">{{ $inquiry->name }}</p>
                                <p class="mt-0.5 text-[11px] text-slate-400">{{ $inquiry->service }}</p>
                            </div>
                            <span class="text-[10px] uppercase tracking-[0.12em] text-slate-400">{{ $inquiry->status }}</span>
                        </div>
                        <p class="mt-2 text-xs text-slate-500">{{ $inquiry->created_at->format('d M Y, H:i') }}</p>
                    </a>
                @endforeach
            </div>

            <div class="border-t border-slate-100 px-5 py-4">
                {{ $inquiries->links() }}
            </div>
        @endif
    </div>
@endsection
