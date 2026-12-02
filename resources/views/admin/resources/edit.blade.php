@extends('admin.layouts.app')

@section('title', ($item->exists ? 'Edit' : 'Add').' '.strtolower($definition['singular']))

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <a href="{{ route('admin.resources.index', $resource) }}" class="inline-flex items-center gap-2 text-[11px] font-semibold text-slate-400 transition hover:text-ink">
                <x-icon name="arrow-left" class="h-3.5 w-3.5" />
                {{ $definition['label'] }}
            </a>
            <h2 class="mt-3 font-display text-2xl font-bold tracking-[-0.04em] text-ink">
                {{ $item->exists ? 'Edit '.strtolower($definition['singular']) : 'Add '.strtolower($definition['singular']) }}
            </h2>
            <p class="mt-1 max-w-xl text-sm text-steel">{{ $definition['description'] }}</p>
        </div>

        @if ($item->exists && in_array($resource, ['services', 'books'], true) && $item->slug)
            <a href="{{ route($resource.'.show', $item) }}" target="_blank" rel="noopener" class="btn btn-light shrink-0 !border !border-slate-200 !px-4 !py-2.5 !text-xs">
                View live
                <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
            </a>
        @endif
    </div>

    <form method="POST" action="{{ $item->exists ? route('admin.resources.update', [$resource, $item->id]) : route('admin.resources.store', $resource) }}" enctype="multipart/form-data" class="mt-8 max-w-4xl">
        @csrf
        @if ($item->exists)
            @method('PUT')
        @endif

        <div class="grid gap-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-card sm:grid-cols-2 sm:p-6">
            @foreach ($definition['fields'] as $field)
                @include('admin.partials.field', [
                    'field' => $field,
                    'value' => $item->{$field['key']} ?? null,
                ])
            @endforeach
        </div>

        <div class="mt-5 flex flex-wrap items-center gap-3">
            <button type="submit" class="btn btn-dark !px-5 !py-3 !text-xs">
                {{ $item->exists ? 'Save changes' : 'Create '.strtolower($definition['singular']) }}
                <x-icon name="check" class="h-4 w-4" />
            </button>
            <a href="{{ route('admin.resources.index', $resource) }}" class="text-xs font-semibold text-slate-400 transition hover:text-ink">Cancel</a>
        </div>
    </form>

    @if ($item->exists)
        <form method="POST" action="{{ route('admin.resources.destroy', [$resource, $item->id]) }}" onsubmit="return confirm('Delete this {{ strtolower($definition['singular']) }}? This cannot be undone.');" class="mt-8 max-w-4xl rounded-2xl border border-red-200 bg-red-50/60 p-5">
            @csrf
            @method('DELETE')
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold text-red-700">Delete {{ strtolower($definition['singular']) }}</p>
                    <p class="mt-1 text-[11px] text-red-600/80">This action cannot be undone.</p>
                </div>
                <button type="submit" class="inline-flex items-center gap-2 self-start rounded-full border border-red-200 bg-white px-3.5 py-2 text-[11px] font-semibold text-red-500 transition hover:bg-red-500 hover:text-white">
                    <x-icon name="close" class="h-3.5 w-3.5" />
                    Delete
                </button>
            </div>
        </form>
    @endif
@endsection
