<?php

namespace App\Http\Controllers;

use App\Models\AlbumMedia;
use App\Support\SiteContent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $albums = app(SiteContent::class)->get()['albums'] ?? [];

        return view('pages.gallery', compact('albums'));
    }

    public function show(Request $request, string $album): View|RedirectResponse
    {
        $albums = collect(app(SiteContent::class)->get()['albums'] ?? []);

        $category = $albums->first(function (array $category) use ($album) {
            return in_array($album, $category['slugs'] ?? [$category['slug']], true);
        });

        abort_if(! $category, 404);

        $type = $request->query('type') === 'video' ? 'video' : 'image';

        if ($category['slug'] !== $album) {
            return redirect()->route('gallery.show', [
                'album' => $category['slug'],
                'type' => $type,
            ]);
        }

        $items = collect($type === 'video' ? $category['videos'] : $category['photos']);
        $perPage = 10;
        $page = max(1, (int) LengthAwarePaginator::resolveCurrentPage());
        $lastPage = max(1, (int) ceil($items->count() / $perPage));
        $page = min($page, $lastPage);

        $media = new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            [
                'path' => route('gallery.show', $category['slug']),
                'query' => $request->query(),
            ],
        );

        return view('pages.gallery-show', compact('category', 'media', 'type'));
    }

    public function recordView(AlbumMedia $media): JsonResponse
    {
        abort_unless($media->album?->is_published, 404);

        $media->increment('views');

        return response()->json(['views' => (int) $media->fresh()->views]);
    }
}
