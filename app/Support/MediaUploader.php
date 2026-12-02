<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaUploader
{
    public function store(UploadedFile $file, string $directory = 'media/uploads'): string
    {
        File::ensureDirectoryExists(public_path($directory));

        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'upload';
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension());
        $name = $base.'-'.Str::lower(Str::random(8)).'.'.$extension;

        $file->move(public_path($directory), $name);

        return trim($directory, '/').'/'.$name;
    }

    public function storePrivate(UploadedFile $file, string $directory = 'books'): string
    {
        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'book';
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension());
        $name = $base.'-'.Str::lower(Str::random(8)).'.'.$extension;

        return $file->storeAs(trim($directory, '/'), $name, 'local');
    }

    public function remove(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'media/')) {
            return;
        }

        $fullPath = public_path($path);

        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }

    public function removePrivate(?string $path): void
    {
        if (! $path || ! Storage::disk('local')->exists($path)) {
            return;
        }

        Storage::disk('local')->delete($path);
    }
}
