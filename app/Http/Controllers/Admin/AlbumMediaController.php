<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\AlbumMedia;
use App\Support\MediaUploader;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class AlbumMediaController extends Controller
{
    private const ALLOWED_MIMES = 'jpg,jpeg,png,webp,gif,avif,mp4,webm,mov,m4v,ogv,ogg,avi';

    public function __construct(private readonly MediaUploader $media) {}

    public function store(Request $request, Album $album): RedirectResponse|JsonResponse
    {
        $request->validate([
            'files' => ['required_without:file', 'array', 'max:20'],
            'files.*' => ['required', 'file', 'mimes:'.self::ALLOWED_MIMES, 'max:49152'],
            'file' => ['required_without:files', 'file', 'mimes:'.self::ALLOWED_MIMES, 'max:49152'],
        ]);

        $uploads = $request->hasFile('file')
            ? [$request->file('file')]
            : $request->file('files', []);

        $created = $this->storeUploads($album, $uploads);
        $message = count($created).' '.Str::plural('file', count($created)).' uploaded to '.$album->title.'.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'media' => $created], 201);
        }

        return back()->with('status', $message);
    }

    public function destroy(Album $album, AlbumMedia $media): RedirectResponse
    {
        abort_unless($media->album_id === $album->id, 404);

        $this->media->remove($media->path);
        $media->delete();

        return back()->with('status', 'Media removed from '.$album->title.'.');
    }

    /**
     * @param  array<int, UploadedFile>  $uploads
     * @return array<int, array<string, mixed>>
     */
    private function storeUploads(Album $album, array $uploads): array
    {
        $sortOrder = (int) $album->media()->max('sort_order');
        $created = [];

        foreach ($uploads as $file) {
            $sortOrder++;
            $extension = strtolower($file->getClientOriginalExtension());
            $isVideo = str_starts_with((string) $file->getMimeType(), 'video/')
                || in_array($extension, ['mp4', 'webm', 'mov', 'm4v', 'ogv', 'ogg', 'avi'], true);

            $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $title = Str::limit(Str::title(str_replace(['-', '_'], ' ', $name)), 180, '') ?: 'Untitled media';
            $path = $this->media->store($file, 'media/albums/'.$album->id);

            $media = $album->media()->create([
                'type' => $isVideo ? 'video' : 'image',
                'path' => $path,
                'title' => $title,
                'alt' => $album->title.' — '.$title,
                'sort_order' => $sortOrder,
            ]);

            $created[] = [
                'id' => $media->id,
                'type' => $media->type,
                'path' => $media->path,
                'title' => $media->title,
            ];
        }

        return $created;
    }
}
