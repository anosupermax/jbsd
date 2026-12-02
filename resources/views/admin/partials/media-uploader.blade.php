@php
    $albumOptions = $albumOptions ?? null;
    $mediaKind = $mediaKind ?? 'both';
    $maxMb = $maxMb ?? 48;
    $maxBytes = $maxMb * 1024 * 1024;
    $uid = 'media-upload-'.uniqid();

    $accept = match ($mediaKind) {
        'image' => 'image/*',
        'video' => 'video/mp4,video/webm,video/quicktime,video/ogg',
        default => 'image/*,video/mp4,video/webm,video/quicktime,video/ogg',
    };

    $prefixes = match ($mediaKind) {
        'image' => 'image/',
        'video' => 'video/',
        default => 'image/,video/',
    };

    $dropTitle = match ($mediaKind) {
        'image' => 'Drag & drop photos here',
        'video' => 'Drag & drop videos here',
        default => 'Drag & drop photos and videos here',
    };

    $dropHint = match ($mediaKind) {
        'image' => 'or click to browse. Up to '.$maxMb.'MB per photo; JPG, PNG, WebP and GIF.',
        'video' => 'or click to browse. Up to '.$maxMb.'MB per video; MP4, WebM and MOV.',
        default => 'or click to browse. Up to '.$maxMb.'MB per file; JPG, PNG, WebP, GIF, MP4, WebM and MOV.',
    };

    $buttonLabel = $buttonLabel ?? ($mediaKind === 'video' ? 'Upload videos' : 'Upload media');
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-card" data-upload-form data-upload-prefixes="{{ $prefixes }}" data-upload-max-bytes="{{ $maxBytes }}" data-upload-noun="{{ $mediaKind === 'video' ? 'video' : 'file' }}" data-upload-label="{{ $buttonLabel }}">
    @csrf

    @if ($albumOptions !== null)
        <div class="mb-4">
            <label for="{{ $uid }}-album" class="form-label">Category <span class="text-flame">*</span></label>
            <select id="{{ $uid }}-album" name="album_id" class="form-input" required>
                <option value="">Choose a category…</option>
                @foreach ($albumOptions as $albumId => $albumTitle)
                    <option value="{{ $albumId }}" @selected((string) old('album_id') === (string) $albumId)>{{ $albumTitle }}</option>
                @endforeach
            </select>
        </div>
    @endif

    <label data-dropzone class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-200 bg-mist/50 px-6 py-10 text-center transition hover:border-ice/60 hover:bg-frost/50">
        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-ice shadow-card">
            <x-icon name="upload" class="h-5 w-5" />
        </span>
        <span class="mt-4 text-sm font-semibold text-ink">{{ $dropTitle }}</span>
        <span class="mt-1 text-[11px] text-slate-400">{{ $dropHint }}</span>
        <input type="file" name="files[]" multiple accept="{{ $accept }}" class="sr-only" data-upload-input>
    </label>

    <p data-upload-feedback class="mt-2 hidden text-[11px] font-medium text-red-600"></p>

    <ul data-upload-list class="mt-4 hidden space-y-2"></ul>

    <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-[11px] text-slate-400">Media is saved immediately after upload.</p>
        <button type="submit" data-upload-submit disabled class="btn btn-dark !px-5 !py-2.5 !text-xs disabled:cursor-not-allowed disabled:opacity-40">
            <x-icon name="upload" class="h-4 w-4" />
            <span data-upload-submit-label>{{ $buttonLabel }}</span>
        </button>
    </div>
</form>
