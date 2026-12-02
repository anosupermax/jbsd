@extends('admin.layouts.app')

@section('title', 'Edit video')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <a href="{{ route('admin.albums.index') }}" class="inline-flex items-center gap-2 text-[11px] font-semibold text-slate-400 transition hover:text-ink">
                <x-icon name="arrow-left" class="h-3.5 w-3.5" />
                Our Gallery
            </a>
            <h2 class="mt-3 font-display text-2xl font-bold tracking-[-0.04em] text-ink">Edit video</h2>
            <p class="mt-1 max-w-xl text-sm text-steel">Update the title, category and caption shown on Our Gallery.</p>
        </div>

        @if ($video->album && $video->album->is_published)
            <a href="{{ route('gallery') }}" target="_blank" rel="noopener" class="btn btn-light shrink-0 !border !border-slate-200 !px-4 !py-2.5 !text-xs">
                View live gallery
                <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
            </a>
        @endif
    </div>

    <div class="mt-8 grid max-w-6xl gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <div class="space-y-6">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
                <div class="aspect-video bg-ink">
                    <video src="{{ asset($video->path) }}" controls preload="metadata" playsinline class="h-full w-full object-contain"></video>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 px-4 py-3">
                    <p class="truncate text-[10px] text-slate-400">{{ $video->path }}</p>
                    <span class="rounded-full border border-slate-200 bg-slate-100 px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.1em] text-slate-500">{{ $video->album?->title ?? 'No category' }}</span>
                </div>
            </div>

            @if ($video->album)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 text-xs text-slate-500 shadow-card">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <p>This video belongs to <a href="{{ route('admin.albums.edit', $video->album) }}" class="font-semibold text-ice transition hover:text-navy">{{ $video->album->title }}</a>.</p>
                        <a href="{{ route('admin.albums.edit', $video->album) }}" class="font-semibold text-ice transition hover:text-navy">View category media</a>
                    </div>
                </div>
            @endif
        </div>

        <div class="space-y-6">
            <form method="POST" action="{{ route('admin.videos.update', $video) }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-card">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    <div>
                        <label for="video-title" class="form-label">Title <span class="text-flame">*</span></label>
                        <input type="text" id="video-title" name="title" value="{{ old('title', $video->title) }}" @class(['form-input', 'form-field-error' => $errors->has('title')]) required>
                        @error('title')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="video-album" class="form-label">Category <span class="text-flame">*</span></label>
                        <select id="video-album" name="album_id" @class(['form-input', 'form-field-error' => $errors->has('album_id')]) required>
                            @foreach ($albums as $album)
                                <option value="{{ $album->id }}" @selected((string) old('album_id', $video->album_id) === (string) $album->id)>{{ $album->title }}</option>
                            @endforeach
                        </select>
                        @error('album_id')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="video-caption" class="form-label">Caption</label>
                        <textarea id="video-caption" name="caption" rows="4" @class(['form-input resize-y', 'form-field-error' => $errors->has('caption')])>{{ old('caption', $video->caption) }}</textarea>
                        @error('caption')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="video-sort-order" class="form-label">Sort order</label>
                        <input type="number" id="video-sort-order" name="sort_order" value="{{ old('sort_order', $video->sort_order) }}" min="0" max="9999" @class(['form-input', 'form-field-error' => $errors->has('sort_order')]) required>
                        @error('sort_order')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-5 flex flex-wrap items-center gap-3">
                    <button type="submit" class="btn btn-dark !px-5 !py-2.5 !text-xs">
                        Save video
                        <x-icon name="check" class="h-4 w-4" />
                    </button>
                    <a href="{{ route('admin.albums.index') }}" class="text-xs font-semibold text-slate-400 transition hover:text-ink">Cancel</a>
                </div>
            </form>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-card">
                <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-400">Details</p>
                <dl class="mt-3 space-y-2 text-xs text-slate-500">
                    <div class="flex items-center justify-between gap-4">
                        <dt>File</dt>
                        <dd class="truncate text-right font-medium text-ink">{{ basename($video->path) }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt>Uploaded</dt>
                        <dd class="font-medium text-ink">{{ $video->created_at?->format('j M Y') }}</dd>
                    </div>
                </dl>
            </div>

            <form method="POST" action="{{ route('admin.videos.destroy', $video) }}" onsubmit="return confirm('Remove this video? The file will be deleted.');" class="rounded-2xl border border-red-200 bg-red-50/60 p-5">
                @csrf
                @method('DELETE')
                <p class="text-xs font-semibold text-red-700">Remove video</p>
                <p class="mt-1 text-[11px] text-red-600/80">Deletes the video file and removes it from Our Gallery.</p>
                <button type="submit" class="mt-3 inline-flex items-center gap-2 rounded-full border border-red-200 bg-white px-3.5 py-2 text-[11px] font-semibold text-red-500 transition hover:bg-red-500 hover:text-white">
                    <x-icon name="close" class="h-3.5 w-3.5" />
                    Remove video
                </button>
            </form>
        </div>
    </div>
@endsection
