@extends('admin.layouts.app')

@section('title', 'Gallery videos')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-400">Website content</p>
            <h2 class="mt-1 font-display text-2xl font-bold tracking-[-0.04em] text-ink">Gallery videos</h2>
            <p class="mt-1 max-w-xl text-sm text-steel">All videos across your gallery categories. Upload and manage photos and videos together in Our Gallery.</p>
        </div>
        <a href="{{ route('admin.albums.index') }}" class="btn btn-dark shrink-0 !px-4 !py-2.5 !text-xs">
            <x-icon name="cube" class="h-4 w-4" />
            Manage Our Gallery
        </a>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-card">
            <div class="flex items-start justify-between">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-frost text-ice">
                    <x-icon name="play" class="h-5 w-5" />
                </span>
            </div>
            <p class="mt-5 font-display text-3xl font-bold tracking-[-0.05em] text-ink">{{ $totalVideos }}</p>
            <p class="mt-1 text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">{{ \Illuminate\Support\Str::plural('Video', $totalVideos) }}</p>
            <p class="mt-1 text-[11px] text-slate-400">Across {{ $albumsWithVideos }} {{ \Illuminate\Support\Str::plural('category', $albumsWithVideos) }}.</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-card">
            <div class="flex items-start justify-between">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-frost text-ice">
                    <x-icon name="cube" class="h-5 w-5" />
                </span>
            </div>
            <p class="mt-5 font-display text-3xl font-bold tracking-[-0.05em] text-ink">{{ $videoGalleries->count() }}</p>
            <p class="mt-1 text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Gallery {{ \Illuminate\Support\Str::plural('category', $videoGalleries->count()) }}</p>
            <p class="mt-1 text-[11px] text-slate-400">Categories available for photos and videos.</p>
        </div>
    </div>

    <div class="mt-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-400">Gallery categories</p>
                <h3 class="mt-1 font-display text-xl font-bold tracking-[-0.03em] text-ink">Organise photos and videos together</h3>
                <p class="mt-1 text-sm text-steel">Every category supports both photos and videos. Manage them from Our Gallery.</p>
            </div>
            <a href="{{ route('admin.albums.index') }}" class="btn btn-dark shrink-0 !px-4 !py-2.5 !text-xs">
                <x-icon name="cube" class="h-4 w-4" />
                Manage Our Gallery
            </a>
        </div>

        @if ($videoGalleries->isEmpty())
            <div class="mt-4 rounded-2xl border border-dashed border-slate-200 bg-white p-8 text-center">
                <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-2xl bg-frost text-ice">
                    <x-icon name="play" class="h-5 w-5" />
                </span>
                <p class="mt-3 font-display text-base font-semibold text-ink">No gallery categories yet.</p>
                <p class="mt-1 text-xs text-steel">Create your first category in Our Gallery, then upload photos and videos into it.</p>
                <a href="{{ route('admin.albums.create') }}" class="btn btn-dark mt-4 !px-4 !py-2.5 !text-xs">Create category</a>
            </div>
        @else
            <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($videoGalleries as $gallery)
                    <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-card">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-ink">{{ $gallery->title }}</p>
                                <p class="mt-0.5 text-[10px] text-slate-400">{{ $gallery->videos_count }} {{ \Illuminate\Support\Str::plural('video', $gallery->videos_count) }} · order {{ $gallery->sort_order }}</p>
                            </div>
                            @if ($gallery->is_published)
                                <span class="shrink-0 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.1em] text-emerald-700">Published</span>
                            @else
                                <span class="shrink-0 rounded-full border border-slate-200 bg-slate-100 px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.1em] text-slate-400">Hidden</span>
                            @endif
                        </div>
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <a href="{{ route('admin.albums.edit', $gallery) }}" class="inline-flex h-8 items-center rounded-full border border-slate-200 px-3 text-[11px] font-semibold text-slate-500 transition hover:border-ice hover:text-ice">Manage</a>
                            @if ($gallery->is_published)
                                <a href="{{ route('gallery') }}" target="_blank" rel="noopener" class="inline-flex h-8 items-center rounded-full border border-slate-200 px-3 text-[11px] font-semibold text-slate-500 transition hover:border-ice hover:text-ice">View</a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    <div class="mt-8">
        <form method="GET" action="{{ route('admin.videos.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <div class="relative flex-1 sm:max-w-xs">
                <input type="search" name="q" value="{{ $search }}" placeholder="Search videos or categories…" class="form-input !py-2.5 text-xs">
            </div>
            <select name="album" class="form-input !py-2.5 text-xs sm:w-56">
                <option value="">All categories</option>
                @foreach ($filterAlbums as $album)
                    <option value="{{ $album->id }}" @selected($albumFilter === $album->id)>{{ $album->title }}</option>
                @endforeach
            </select>
            <div class="flex items-center gap-3">
                <button type="submit" class="btn btn-light !border !border-slate-200 !px-4 !py-2.5 !text-xs">Filter</button>
                @if ($search !== '' || $albumFilter > 0)
                    <a href="{{ route('admin.videos.index') }}" class="text-xs font-semibold text-slate-400 transition hover:text-ink">Clear</a>
                @endif
            </div>
            <p class="text-xs text-slate-400 sm:ml-auto">{{ $videos->total() }} {{ \Illuminate\Support\Str::plural('video', $videos->total()) }}</p>
        </form>

        @if ($videos->isEmpty())
            <div class="mt-4 rounded-2xl border border-dashed border-slate-200 bg-white px-6 py-16 text-center">
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-frost text-ice">
                    <x-icon name="play" class="h-6 w-6" />
                </span>
                <h3 class="mt-4 font-display text-lg font-semibold text-ink">
                    {{ $search !== '' || $albumFilter > 0 ? 'No matching videos.' : 'No videos yet.' }}
                </h3>
                <p class="mt-1 text-sm text-steel">
                    {{ $search !== '' || $albumFilter > 0 ? 'Try a different search or category.' : 'Upload videos from a gallery category in Our Gallery.' }}
                </p>
                @if ($search !== '' || $albumFilter > 0)
                    <a href="{{ route('admin.videos.index') }}" class="mt-4 inline-flex text-xs font-semibold text-ice">Clear filters</a>
                @endif
            </div>
        @else
            <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($videos as $video)
                    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
                        <div class="aspect-video bg-ink">
                            <video src="{{ asset($video->path) }}#t=0.1" controls preload="metadata" playsinline class="h-full w-full object-contain"></video>
                        </div>
                        <div class="p-4">
                            <p class="truncate text-sm font-semibold text-ink">{{ $video->title ?: 'Untitled video' }}</p>
                            <p class="mt-0.5 truncate text-[10px] text-slate-400">
                                @if ($video->album)
                                    <a href="{{ route('admin.albums.edit', $video->album) }}" class="transition hover:text-ice">{{ $video->album->title }}</a>
                                @else
                                    Unassigned
                                @endif
                                · {{ basename($video->path) }}
                            </p>
                            <div class="mt-3 flex items-center gap-2">
                                <a href="{{ route('admin.videos.edit', $video) }}" class="inline-flex h-8 items-center rounded-full border border-slate-200 px-3 text-[11px] font-semibold text-slate-500 transition hover:border-ice hover:text-ice">Edit</a>
                                <form method="POST" action="{{ route('admin.videos.destroy', $video) }}" onsubmit="return confirm('Remove this video? The file will be deleted.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex h-8 items-center rounded-full border border-red-200 px-3 text-[11px] font-semibold text-red-500 transition hover:bg-red-500 hover:text-white">Remove</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $videos->links() }}
            </div>
        @endif
    </div>
@endsection
