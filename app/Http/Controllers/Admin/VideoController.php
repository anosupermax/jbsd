<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\AlbumMedia;
use App\Support\MediaUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class VideoController extends Controller
{
    public function __construct(private readonly MediaUploader $media) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $albumFilter = (int) $request->query('album', 0);

        $videos = AlbumMedia::query()
            ->with('album')
            ->where('type', 'video')
            ->when($albumFilter > 0, fn ($query) => $query->where('album_id', $albumFilter))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%'.$search.'%')
                        ->orWhere('path', 'like', '%'.$search.'%')
                        ->orWhereHas('album', fn ($query) => $query->where('title', 'like', '%'.$search.'%'));
                });
            })
            ->orderBy('album_id')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(24)
            ->withQueryString();

        $videoGalleries = Album::query()
            ->ordered()
            ->withCount('videos')
            ->get();

        $filterAlbums = Album::query()
            ->ordered()
            ->get();

        $totalVideos = AlbumMedia::query()->where('type', 'video')->count();
        $albumsWithVideos = Album::query()->whereHas('videos')->count();

        return view('admin.videos.index', compact(
            'videos',
            'videoGalleries',
            'filterAlbums',
            'totalVideos',
            'albumsWithVideos',
            'search',
            'albumFilter',
        ));
    }

    public function edit(AlbumMedia $video): View
    {
        $this->ensureVideo($video);

        $video->load('album');

        $albums = Album::query()
            ->ordered()
            ->get();

        return view('admin.videos.edit', compact('video', 'albums'));
    }

    public function update(Request $request, AlbumMedia $video): RedirectResponse
    {
        $this->ensureVideo($video);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'album_id' => ['required', 'integer', 'exists:albums,id'],
            'caption' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);

        $album = Album::query()->find($validated['album_id']);

        if (! $album) {
            throw ValidationException::withMessages([
                'album_id' => 'Choose a gallery category for this video.',
            ]);
        }

        $video->update([
            'album_id' => $album->id,
            'title' => $validated['title'],
            'caption' => $validated['caption'] ?? null,
            'alt' => $album->title.' — '.$validated['title'],
            'sort_order' => $validated['sort_order'],
        ]);

        return back()->with('status', 'Video updated.');
    }

    public function destroy(AlbumMedia $video): RedirectResponse
    {
        $this->ensureVideo($video);

        $album = $video->album;

        $this->media->remove($video->path);
        $video->delete();

        if ($album) {
            return redirect()->route('admin.albums.edit', $album)->with('status', 'Video removed.');
        }

        return redirect()->route('admin.albums.index')->with('status', 'Video removed.');
    }

    private function ensureVideo(AlbumMedia $video): void
    {
        abort_unless($video->isVideo(), 404);
    }
}
