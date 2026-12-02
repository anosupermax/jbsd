@extends('admin.layouts.app')

@section('title', 'Site settings')

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-400">Configuration</p>
                <h2 class="mt-1 font-display text-2xl font-bold tracking-[-0.04em] text-ink">Site settings</h2>
                <p class="mt-1 max-w-xl text-sm text-steel">Business identity, contact details, homepage media, SEO and page copy. Changes go live immediately.</p>
            </div>
            <button type="submit" class="btn btn-dark shrink-0 !px-5 !py-3 !text-xs">
                Save all settings
                <x-icon name="check" class="h-4 w-4" />
            </button>
        </div>

        <div class="mt-8 space-y-6">
            @foreach ($groups as $group)
                <section class="rounded-2xl border border-slate-200 bg-white shadow-card">
                    <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                        <h3 class="font-display text-sm font-semibold text-ink">{{ $group['title'] }}</h3>
                        <p class="mt-1 text-[11px] leading-relaxed text-slate-400">{{ $group['description'] }}</p>
                    </div>

                    <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
                        @foreach ($group['fields'] as $field)
                            @include('admin.partials.field', [
                                'field' => $field,
                                'value' => $values[$field['key']] ?? null,
                            ])
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>

        <div class="mt-6 flex justify-end">
            <button type="submit" class="btn btn-dark !px-5 !py-3 !text-xs">
                Save all settings
                <x-icon name="check" class="h-4 w-4" />
            </button>
        </div>
    </form>
@endsection
