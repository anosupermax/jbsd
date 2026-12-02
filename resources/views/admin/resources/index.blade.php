@extends('admin.layouts.app')

@section('title', $definition['label'])

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-400">Website content</p>
            <h2 class="mt-1 font-display text-2xl font-bold tracking-[-0.04em] text-ink">{{ $definition['label'] }}</h2>
            <p class="mt-1 max-w-xl text-sm text-steel">{{ $definition['description'] }}</p>
        </div>
        <a href="{{ route('admin.resources.create', $resource) }}" class="btn btn-dark shrink-0 !px-4 !py-2.5 !text-xs">
            <x-icon name="plus" class="h-4 w-4" />
            Add {{ strtolower($definition['singular']) }}
        </a>
    </div>

    <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" action="{{ route('admin.resources.index', $resource) }}" class="flex w-full max-w-sm items-center gap-2">
            <div class="relative flex-1">
                <input type="search" name="q" value="{{ $term }}" placeholder="Search {{ strtolower($definition['label']) }}…" class="form-input !py-2.5 text-xs">
            </div>
            <button type="submit" class="btn btn-light !border !border-slate-200 !px-4 !py-2.5 !text-xs">Search</button>
        </form>

        <p class="text-xs text-slate-400">{{ $items->total() }} {{ \Illuminate\Support\Str::plural(strtolower($definition['singular']), $items->total()) }}</p>
    </div>

    <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
        @if ($items->isEmpty())
            <div class="px-6 py-16 text-center">
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-frost text-ice">
                    <x-icon name="cube" class="h-6 w-6" />
                </span>
                <h3 class="mt-4 font-display text-lg font-semibold text-ink">
                    {{ $term !== '' ? 'No matching records.' : 'Nothing here yet.' }}
                </h3>
                <p class="mt-1 text-sm text-steel">
                    {{ $term !== '' ? 'Try a different search term.' : 'Add the first '.strtolower($definition['singular']).' to get started.' }}
                </p>
                @if ($term !== '')
                    <a href="{{ route('admin.resources.index', $resource) }}" class="mt-4 inline-flex text-xs font-semibold text-ice">Clear search</a>
                @else
                    <a href="{{ route('admin.resources.create', $resource) }}" class="btn btn-dark mt-5 !px-4 !py-2.5 !text-xs">Add {{ strtolower($definition['singular']) }}</a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-100 bg-slate-50/70 text-[10px] uppercase tracking-[0.14em] text-slate-400">
                        <tr>
                            @foreach ($definition['columns'] as $column)
                                <th class="whitespace-nowrap px-5 py-3 font-semibold">{{ $column['label'] }}</th>
                            @endforeach
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($items as $item)
                            <tr class="transition hover:bg-slate-50">
                                @foreach ($definition['columns'] as $column)
                                    @php
                                        $key = $column['key'];
                                        $type = $column['type'] ?? 'text';
                                        $value = data_get($item, $key);
                                    @endphp
                                    <td class="px-5 py-4 align-middle">
                                        @if ($type === 'image')
                                            @if ($value)
                                                <img src="{{ asset($value) }}" alt="" class="h-12 w-16 rounded-lg border border-slate-200 object-cover">
                                            @else
                                                <span class="flex h-12 w-16 items-center justify-center rounded-lg border border-dashed border-slate-200 text-slate-300">
                                                    <x-icon name="plus" class="h-4 w-4" />
                                                </span>
                                            @endif
                                        @elseif ($type === 'boolean')
                                            @if ($value)
                                                <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.1em] text-emerald-700">Yes</span>
                                            @else
                                                <span class="rounded-full border border-slate-200 bg-slate-100 px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.1em] text-slate-400">No</span>
                                            @endif
                                        @elseif ($type === 'strong')
                                            <a href="{{ route('admin.resources.edit', [$resource, $item->id]) }}" class="font-semibold text-ink transition hover:text-ice">{{ $value }}</a>
                                            @if (! empty($item->slug))
                                                <p class="mt-0.5 max-w-[16rem] truncate text-[10px] text-slate-400">/{{ $item->slug }}</p>
                                            @endif
                                        @elseif ($type === 'price')
                                            <span class="text-xs font-semibold text-ink">{{ \App\Models\Book::formatPrice($value) ?: '—' }}</span>
                                        @elseif ($type === 'number')
                                            <span class="text-xs text-slate-400">{{ $value }}</span>
                                        @else
                                            <span class="block max-w-[18rem] truncate text-xs text-slate-500">{{ $value ?: '—' }}</span>
                                        @endif
                                    </td>
                                @endforeach
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.resources.edit', [$resource, $item->id]) }}" class="inline-flex h-8 items-center rounded-full border border-slate-200 px-3 text-[11px] font-semibold text-slate-500 transition hover:border-ice hover:text-ice">Edit</a>
                                        <form method="POST" action="{{ route('admin.resources.destroy', [$resource, $item->id]) }}" onsubmit="return confirm('Delete this {{ strtolower($definition['singular']) }}? This cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex h-8 items-center rounded-full border border-red-200 px-3 text-[11px] font-semibold text-red-500 transition hover:bg-red-500 hover:text-white">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 px-5 py-4">
                {{ $items->links() }}
            </div>
        @endif
    </div>
@endsection
