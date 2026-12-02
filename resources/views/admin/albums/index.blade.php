@extends('admin.layouts.app')

@section('title', 'Our Gallery')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-400">Website content</p>
            <h2 class="mt-1 font-display text-2xl font-bold tracking-[-0.04em] text-ink">Our Gallery</h2>
            <p class="mt-1 max-w-xl text-sm text-steel">Create categories, then upload photos and videos together. Media appears on Our Gallery, filterable by category title.</p>
        </div>
        <a href="{{ route('admin.albums.create') }}" class="btn btn-dark shrink-0 !px-4 !py-2.5 !text-xs">
            <x-icon name="plus" class="h-4 w-4" />
            Create category
        </a>
    </div>

    <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" action="{{ route('admin.albums.index') }}" class="flex w-full max-w-sm items-center gap-2">
            <div class="relative flex-1">
                <input type="search" name="q" value="{{ $term }}" placeholder="Search categories…" class="form-input !py-2.5 text-xs">
            </div>
            <button type="submit" class="btn btn-light !border !border-slate-200 !px-4 !py-2.5 !text-xs">Search</button>
        </form>

        <p class="text-xs text-slate-400">{{ $albums->total() }} {{ \Illuminate\Support\Str::plural('category', $albums->total()) }}</p>
    </div>

    <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
        @if ($albums->isEmpty())
            <div class="px-6 py-16 text-center">
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-frost text-ice">
                    <x-icon name="cube" class="h-6 w-6" />
                </span>
                <h3 class="mt-4 font-display text-lg font-semibold text-ink">
                    {{ $term !== '' ? 'No matching categories.' : 'No categories yet.' }}
                </h3>
                <p class="mt-1 text-sm text-steel">
                    {{ $term !== '' ? 'Try a different search term.' : 'Create your first category, then add photos and videos to it.' }}
                </p>
                @if ($term !== '')
                    <a href="{{ route('admin.albums.index') }}" class="mt-4 inline-flex text-xs font-semibold text-ice">Clear search</a>
                @else
                    <a href="{{ route('admin.albums.create') }}" class="btn btn-dark mt-5 !px-4 !py-2.5 !text-xs">Create category</a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-100 bg-slate-50/70 text-[10px] uppercase tracking-[0.14em] text-slate-400">
                        <tr>
                            <th class="whitespace-nowrap px-5 py-3 font-semibold">Category</th>
                            <th class="whitespace-nowrap px-5 py-3 font-semibold">Media</th>
                            <th class="whitespace-nowrap px-5 py-3 font-semibold">Published</th>
                            <th class="whitespace-nowrap px-5 py-3 font-semibold">Order</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($albums as $album)
                            <tr class="transition hover:bg-slate-50">
                                <td class="px-5 py-4 align-middle">
                                    <a href="{{ route('admin.albums.edit', $album) }}" class="font-semibold text-ink transition hover:text-ice">{{ $album->title }}</a>
                                </td>
                                <td class="px-5 py-4 align-middle">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="rounded-full border border-slate-200 bg-slate-100 px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.1em] text-slate-500">{{ $album->images_count }} {{ \Illuminate\Support\Str::plural('photo', $album->images_count) }}</span>
                                        <span class="rounded-full border border-slate-200 bg-slate-100 px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.1em] text-slate-500">{{ $album->videos_count }} {{ \Illuminate\Support\Str::plural('video', $album->videos_count) }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-4 align-middle">
                                    @if ($album->is_published)
                                        <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.1em] text-emerald-700">Yes</span>
                                    @else
                                        <span class="rounded-full border border-slate-200 bg-slate-100 px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.1em] text-slate-400">No</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 align-middle">
                                    <span class="text-xs text-slate-400">{{ $album->sort_order }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.albums.edit', $album) }}" class="inline-flex h-8 items-center rounded-full border border-slate-200 px-3 text-[11px] font-semibold text-slate-500 transition hover:border-ice hover:text-ice">Manage</a>
                                        <form method="POST" action="{{ route('admin.albums.destroy', $album) }}" onsubmit="return confirm('Delete “{{ $album->title }}” and all of its media? This cannot be undone.');">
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
                {{ $albums->links() }}
            </div>
        @endif
    </div>
@endsection
