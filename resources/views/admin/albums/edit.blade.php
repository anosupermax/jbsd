@extends('admin.layouts.app')

@section('title', ($album->exists ? 'Edit' : 'Create').' gallery category')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <a href="{{ route('admin.albums.index') }}" class="inline-flex items-center gap-2 text-[11px] font-semibold text-slate-400 transition hover:text-ink">
                <x-icon name="arrow-left" class="h-3.5 w-3.5" />
                Our Gallery
            </a>
            <h2 class="mt-3 font-display text-2xl font-bold tracking-[-0.04em] text-ink">
                {{ $album->exists ? 'Edit gallery category' : 'Create gallery category' }}
            </h2>
            <p class="mt-1 max-w-xl text-sm text-steel">
                {{ $album->exists ? 'Update the category details and manage its photos and videos in one place.' : 'Give the category a title, then save it to start uploading photos and videos.' }}
            </p>
        </div>

        @if ($album->exists && $album->is_published)
            <a href="{{ route('gallery') }}" target="_blank" rel="noopener" class="btn btn-light shrink-0 !border !border-slate-200 !px-4 !py-2.5 !text-xs">
                View live gallery
                <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
            </a>
        @endif
    </div>

    <form method="POST" action="{{ $album->exists ? route('admin.albums.update', $album) : route('admin.albums.store') }}" enctype="multipart/form-data" class="mt-8 max-w-4xl">
        @csrf
        @if ($album->exists)
            @method('PUT')
        @endif

        <div class="grid gap-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-card sm:grid-cols-2 sm:p-6">
            <div class="sm:col-span-2">
                <label for="album-title" class="form-label">Category title <span class="text-flame">*</span></label>
                <input type="text" id="album-title" name="title" value="{{ old('title', $album->title) }}" @class(['form-input', 'form-field-error' => $errors->has('title')]) required>
                @error('title')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="album-description" class="form-label">Description</label>
                <textarea id="album-description" name="description" rows="3" @class(['form-input resize-y', 'form-field-error' => $errors->has('description')])>{{ old('description', $album->description) }}</textarea>
                @error('description')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="album-sort-order" class="form-label">Sort order</label>
                <input type="number" id="album-sort-order" name="sort_order" value="{{ old('sort_order', $album->sort_order) }}" min="0" max="9999" @class(['form-input', 'form-field-error' => $errors->has('sort_order')])>
                @error('sort_order')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <input type="hidden" name="is_published" value="0">
                <label for="album-published" class="flex h-full cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-slate-50/60 p-4">
                    <input type="checkbox" id="album-published" name="is_published" value="1" @checked(old('is_published', $album->is_published ?? true)) class="mt-0.5 h-4 w-4 rounded border-slate-300 text-ice focus:ring-ice/20">
                    <span>
                        <span class="block text-sm font-semibold text-ink">Published</span>
                        <span class="mt-0.5 block text-[11px] text-slate-400">Show this category on Our Gallery.</span>
                    </span>
                </label>
            </div>
        </div>

        <div class="mt-5 flex flex-wrap items-center gap-3">
            <button type="submit" class="btn btn-dark !px-5 !py-3 !text-xs">
                {{ $album->exists ? 'Save category details' : 'Create category' }}
                <x-icon name="check" class="h-4 w-4" />
            </button>
            <a href="{{ route('admin.albums.index') }}" class="text-xs font-semibold text-slate-400 transition hover:text-ink">Cancel</a>
        </div>
    </form>

    @if ($album->exists)
        @php
            $media = $album->media;
            $photos = $media->where('type', 'image');
            $videos = $media->where('type', 'video');
        @endphp

        <div class="mt-10 max-w-4xl">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-400">Category media</p>
                    <h3 class="mt-1 font-display text-xl font-bold tracking-[-0.03em] text-ink">Photos & videos</h3>
                    <p class="mt-1 text-sm text-steel">Drag photos and videos into the upload area or browse to select multiple at once.</p>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    <span class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-[9px] font-semibold uppercase tracking-[0.1em] text-slate-500">{{ $photos->count() }} {{ \Illuminate\Support\Str::plural('photo', $photos->count()) }}</span>
                    <span class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-[9px] font-semibold uppercase tracking-[0.1em] text-slate-500">{{ $videos->count() }} {{ \Illuminate\Support\Str::plural('video', $videos->count()) }}</span>
                </div>
            </div>

            <div class="mt-5">
                @include('admin.partials.media-uploader', [
                    'action' => route('admin.albums.media.store', $album),
                    'mediaKind' => 'both',
                ])
            </div>

            @if ($media->isEmpty())
                <div class="mt-5 rounded-2xl border border-dashed border-slate-200 bg-white p-8 text-center">
                    <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-2xl bg-frost text-ice">
                        <x-icon name="upload" class="h-5 w-5" />
                    </span>
                    <p class="mt-3 font-display text-base font-semibold text-ink">No photos or videos in this category yet.</p>
                    <p class="mt-1 text-xs text-steel">Upload media above and it will appear in Our Gallery instantly.</p>
                </div>
            @else
                <div class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($media as $item)
                        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
                            <div class="relative aspect-square bg-slate-100">
                                @if ($item->isVideo())
                                    <video src="{{ asset($item->path) }}#t=0.1" controls preload="metadata" playsinline class="h-full w-full object-cover"></video>
                                    <span class="pointer-events-none absolute left-2 top-2 rounded-full bg-ink/70 px-2 py-1 text-[8px] font-bold uppercase tracking-[0.1em] text-white">Video</span>
                                @else
                                    <img src="{{ asset($item->path) }}" alt="{{ $item->alt }}" class="h-full w-full object-cover" loading="lazy">
                                @endif
                            </div>
                            <div class="p-3">
                                <p class="truncate text-xs font-semibold text-ink">{{ $item->title ?: ($item->isVideo() ? 'Untitled video' : 'Untitled photo') }}</p>
                                <p class="mt-0.5 truncate text-[10px] text-slate-400">{{ basename($item->path) }}</p>
                                <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                    @if ($item->isVideo())
                                        <a href="{{ route('admin.videos.edit', $item) }}" class="inline-flex h-7 items-center rounded-full border border-slate-200 px-2.5 text-[10px] font-semibold text-slate-500 transition hover:border-ice hover:text-ice">Edit details</a>
                                    @endif
                                    <form method="POST" action="{{ route('admin.albums.media.destroy', [$album, $item]) }}" onsubmit="return confirm('Remove this {{ $item->isVideo() ? 'video' : 'photo' }} from the category?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex h-7 items-center rounded-full border border-red-200 px-2.5 text-[10px] font-semibold text-red-500 transition hover:bg-red-500 hover:text-white">
                                            Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <form method="POST" action="{{ route('admin.albums.destroy', $album) }}" onsubmit="return confirm('Delete this category and all of its photos and videos? This cannot be undone.');" class="mt-10 max-w-4xl rounded-2xl border border-red-200 bg-red-50/60 p-5">
            @csrf
            @method('DELETE')
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold text-red-700">Delete category</p>
                    <p class="mt-1 text-[11px] text-red-600/80">Deletes the category, its cover and every uploaded file.</p>
                </div>
                <button type="submit" class="inline-flex items-center gap-2 self-start rounded-full border border-red-200 bg-white px-3.5 py-2 text-[11px] font-semibold text-red-500 transition hover:bg-red-500 hover:text-white">
                    <x-icon name="close" class="h-3.5 w-3.5" />
                    Delete category
                </button>
            </div>
        </form>
    @endif
@endsection
