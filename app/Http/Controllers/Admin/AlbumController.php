<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Support\MediaUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlbumController extends Controller
{
    public function __construct(private readonly MediaUploader $media) {}

    public function index(Request $request): View
    {
        $term = trim($request->string('q')->toString());

        $albums = Album::query()
            ->withCount([
                'media',
                'media as images_count' => fn ($query) => $query->where('type', 'image'),
                'media as videos_count' => fn ($query) => $query->where('type', 'video'),
            ])
            ->when($term !== '', function ($query) use ($term) {
                $query->where(function ($query) use ($term) {
                    $query->where('title', 'like', '%'.$term.'%')
                        ->orWhere('description', 'like', '%'.$term.'%');
                });
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.albums.index', compact('albums', 'term'));
    }

    public function create(): View
    {
        return view('admin.albums.edit', [
            'album' => new Album,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $album = new Album;

        $this->validateAlbum($request);
        $this->fill($request, $album);
        $album->save();

        return redirect()
            ->route('admin.albums.edit', $album)
            ->with('status', 'Category created. Add photos or videos below.');
    }

    public function edit(Album $album): View
    {
        $album->load('media');

        return view('admin.albums.edit', compact('album'));
    }

    public function update(Request $request, Album $album): RedirectResponse
    {
        $this->validateAlbum($request);
        $this->fill($request, $album);
        $album->save();

        return redirect()
            ->route('admin.albums.edit', $album)
            ->with('status', 'Category updated.');
    }

    public function destroy(Album $album): RedirectResponse
    {
        foreach ($album->media as $media) {
            $this->media->remove($media->path);
        }

        $this->media->remove($album->cover_image);
        $album->delete();

        return redirect()
            ->route('admin.albums.index')
            ->with('status', 'Category and all of its media deleted.');
    }

    private function validateAlbum(Request $request): void
    {
        $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:2000'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif,avif', 'max:8192'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);
    }

    private function fill(Request $request, Album $album): void
    {
        $album->title = (string) $request->input('title');
        $album->slug = Album::generateUniqueSlug($album->title, $album);

        if (! $album->exists) {
            $album->kind = Album::KIND_GALLERY;
        }

        if ($request->has('description')) {
            $album->description = $request->filled('description') ? (string) $request->input('description') : null;
        }

        $album->is_published = $request->boolean('is_published');

        if ($request->has('sort_order')) {
            $album->sort_order = (int) $request->input('sort_order');
        }

        if ($request->hasFile('cover_image')) {
            $path = $this->media->store($request->file('cover_image'), 'media/albums/covers');
            $this->media->remove($album->cover_image);
            $album->cover_image = $path;
        } elseif ($request->boolean('remove_cover_image')) {
            $this->media->remove($album->cover_image);
            $album->cover_image = null;
        }
    }
}
