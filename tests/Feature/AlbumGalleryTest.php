<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\AlbumMedia;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AlbumGalleryTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<int, string> */
    private array $existingMedia = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->existingMedia = $this->mediaFiles();
    }

    protected function tearDown(): void
    {
        foreach (array_diff($this->mediaFiles(), $this->existingMedia) as $path) {
            File::delete($path);
        }

        $albumDirectory = public_path('media/albums');

        if (File::isDirectory($albumDirectory)) {
            foreach (File::directories($albumDirectory) as $directory) {
                if (count(File::files($directory)) === 0 && count(File::directories($directory)) === 0) {
                    File::deleteDirectory($directory);
                }
            }
        }

        parent::tearDown();
    }

    /**
     * @return array<int, string>
     */
    private function mediaFiles(): array
    {
        $directory = public_path('media/albums');

        if (! File::isDirectory($directory)) {
            return [];
        }

        return collect(File::allFiles($directory))
            ->map(fn ($file) => $file->getPathname())
            ->all();
    }

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_administrators_can_create_an_album_and_upload_multiple_media(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.albums.store'), [
                'title' => 'Cold Room Installations',
                'is_published' => '1',
                'sort_order' => '2',
            ])
            ->assertRedirect();

        $album = Album::where('title', 'Cold Room Installations')->firstOrFail();

        $this->assertSame('cold-room-installations', $album->slug);
        $this->assertTrue($album->is_published);

        $this->actingAs($admin)
            ->get(route('admin.albums.index'))
            ->assertOk()
            ->assertSee('Cold Room Installations');

        $this->actingAs($admin)
            ->post(route('admin.albums.media.store', $album), [
                'files' => [
                    UploadedFile::fake()->image('cold-room.jpg', 900, 700),
                    UploadedFile::fake()->create('site-tour.mp4', 500, 'video/mp4'),
                ],
            ])
            ->assertRedirect();

        $this->assertSame(2, $album->media()->count());
        $this->assertSame(1, $album->media()->where('type', 'image')->count());
        $this->assertSame(1, $album->media()->where('type', 'video')->count());
        $this->assertTrue(File::exists(public_path($album->media()->firstOrFail()->path)));

        $this->actingAs($admin)
            ->get(route('admin.albums.edit', $album))
            ->assertOk()
            ->assertSee('Cold Room Installations')
            ->assertSeeText('Drag & drop photos and videos here')
            ->assertSee('Photos & videos', false)
            ->assertSee('Edit details');
    }

    public function test_media_endpoint_accepts_single_ajax_uploads(): void
    {
        $album = Album::create([
            'title' => 'Field Notes',
            'slug' => 'field-notes',
            'is_published' => true,
        ]);

        $this->actingAs($this->admin())
            ->postJson(route('admin.albums.media.store', $album), [
                'file' => UploadedFile::fake()->image('installation.png', 640, 480),
            ])
            ->assertCreated()
            ->assertJsonPath('media.0.type', 'image');

        $this->assertSame(1, $album->media()->count());
    }

    public function test_gallery_lists_categories_then_category_page_filters_photos_and_videos(): void
    {
        $album = Album::create([
            'title' => 'Cold Room Installations',
            'slug' => 'cold-room-installations',
            'description' => 'Commissioning days across Lagos.',
            'is_published' => true,
        ]);

        $album->media()->create([
            'type' => 'image',
            'path' => 'media/albums/1/cold-room.jpg',
            'title' => 'Blast freezer commissioning',
            'sort_order' => 1,
        ]);

        $album->media()->create([
            'type' => 'video',
            'path' => 'media/albums/1/site-tour.mp4',
            'title' => 'Site walkthrough',
            'sort_order' => 2,
        ]);

        $hidden = Album::create([
            'title' => 'Private Album',
            'slug' => 'private-album',
            'is_published' => false,
        ]);

        $hidden->media()->create([
            'type' => 'image',
            'path' => 'media/albums/2/hidden.jpg',
            'title' => 'Hidden photo',
            'sort_order' => 1,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Our Gallery')
            ->assertSee('Cold Room Installations')
            ->assertSee('Blast freezer commissioning');

        $this->get(route('gallery'))
            ->assertOk()
            ->assertSee('Choose a category')
            ->assertSee('Cold Room Installations')
            ->assertSee('1 photo')
            ->assertSee('1 video')
            ->assertSee(route('gallery.show', 'cold-room-installations'), false)
            ->assertDontSee('Blast freezer commissioning')
            ->assertDontSee('Site walkthrough')
            ->assertDontSee('Private Album');

        $this->get(route('gallery.show', ['album' => 'cold-room-installations']))
            ->assertOk()
            ->assertSee('Blast freezer commissioning')
            ->assertDontSee('Site walkthrough')
            ->assertSee('data-lightbox', false)
            ->assertSee('data-interest-category="Cold Room Installations"', false);

        $this->get(route('gallery.show', ['album' => 'cold-room-installations', 'type' => 'video']))
            ->assertOk()
            ->assertSee('Site walkthrough')
            ->assertDontSee('Blast freezer commissioning')
            ->assertSee('data-video-src=', false)
            ->assertSee('data-interest-title="Site walkthrough"', false);

        $this->get(route('videos'))->assertRedirect(route('gallery'));
    }

    public function test_photo_and_video_albums_with_the_same_title_share_one_gallery_category(): void
    {
        $photos = Album::create([
            'title' => 'Cold Rooms',
            'slug' => 'cold-rooms',
            'kind' => Album::KIND_GALLERY,
            'is_published' => true,
        ]);

        $photos->media()->create([
            'type' => 'image',
            'path' => 'media/albums/1/panel-build.jpg',
            'title' => 'Panel build',
            'sort_order' => 1,
        ]);

        $videos = Album::create([
            'title' => 'cold rooms',
            'slug' => 'cold-rooms-videos',
            'kind' => Album::KIND_VIDEO,
            'is_published' => true,
        ]);

        $videos->media()->create([
            'type' => 'video',
            'path' => 'media/albums/2/walkthrough.mp4',
            'title' => 'Walkthrough',
            'sort_order' => 2,
        ]);

        $this->get(route('gallery'))
            ->assertOk()
            ->assertSee('Cold Rooms')
            ->assertSee('1 photo')
            ->assertSee('1 video')
            ->assertSee(route('gallery.show', 'cold-rooms'), false)
            ->assertDontSee('cold-rooms-videos')
            ->assertDontSee('Panel build')
            ->assertDontSee('Walkthrough');

        $this->get(route('gallery.show', ['album' => 'cold-rooms']))
            ->assertOk()
            ->assertSee('Panel build')
            ->assertDontSee('Walkthrough');

        $this->get(route('gallery.show', ['album' => 'cold-rooms', 'type' => 'video']))
            ->assertOk()
            ->assertSee('Walkthrough')
            ->assertDontSee('Panel build');

        $this->get(route('gallery.show', 'cold-rooms-videos'))
            ->assertRedirect(route('gallery.show', ['album' => 'cold-rooms', 'type' => 'image']));
    }

    public function test_gallery_category_paginates_ten_items_per_page(): void
    {
        $album = Album::create([
            'title' => 'Paged Category',
            'slug' => 'paged-category',
            'is_published' => true,
        ]);

        for ($i = 1; $i <= 11; $i++) {
            $album->media()->create([
                'type' => 'image',
                'path' => 'media/albums/1/photo-'.$i.'.jpg',
                'title' => 'Photo '.$i,
                'sort_order' => $i,
            ]);
        }

        $this->get(route('gallery.show', $album->slug))
            ->assertOk()
            ->assertSee('data-title="Photo 1"', false)
            ->assertSee('data-title="Photo 10"', false)
            ->assertDontSee('data-title="Photo 11"', false)
            ->assertSee('page=2', false);

        $this->get(route('gallery.show', ['album' => $album->slug, 'page' => 2]))
            ->assertOk()
            ->assertSee('data-title="Photo 11"', false)
            ->assertDontSee('data-title="Photo 1"', false);
    }

    public function test_gallery_items_track_and_display_total_views(): void
    {
        $album = Album::create([
            'title' => 'Cold Room Installations',
            'slug' => 'cold-room-installations',
            'is_published' => true,
        ]);

        $photo = $album->media()->create([
            'type' => 'image',
            'path' => 'media/albums/1/cold-room.jpg',
            'title' => 'Blast freezer commissioning',
            'sort_order' => 1,
        ]);

        $video = $album->media()->create([
            'type' => 'video',
            'path' => 'media/albums/1/site-tour.mp4',
            'title' => 'Site walkthrough',
            'sort_order' => 2,
        ]);

        $this->postJson(route('gallery.media.view', $photo))
            ->assertOk()
            ->assertJsonPath('views', 1);

        $this->postJson(route('gallery.media.view', $photo))
            ->assertOk()
            ->assertJsonPath('views', 2);

        $this->postJson(route('gallery.media.view', $video))
            ->assertOk()
            ->assertJsonPath('views', 1);

        $this->assertSame(2, $photo->fresh()->views);
        $this->assertSame(1, $video->fresh()->views);

        $this->get(route('gallery.show', $album->slug))
            ->assertOk()
            ->assertSee('data-view-url="'.route('gallery.media.view', $photo).'"', false)
            ->assertSee('<span data-view-count>2</span>', false);

        $this->get(route('gallery.show', ['album' => $album->slug, 'type' => 'video']))
            ->assertOk()
            ->assertSee('data-view-url="'.route('gallery.media.view', $video).'"', false)
            ->assertSee('<span data-view-count>1</span>', false);
    }

    public function test_views_cannot_be_recorded_for_unpublished_album_media(): void
    {
        $album = Album::create([
            'title' => 'Private Album',
            'slug' => 'private-album',
            'is_published' => false,
        ]);

        $media = $album->media()->create([
            'type' => 'image',
            'path' => 'media/albums/2/private.jpg',
            'title' => 'Private photo',
            'sort_order' => 1,
        ]);

        $this->postJson(route('gallery.media.view', $media))->assertNotFound();
        $this->assertSame(0, $media->fresh()->views);
    }

    public function test_administrators_can_remove_album_media(): void
    {
        $album = Album::create([
            'title' => 'Temporary Album',
            'slug' => 'temporary-album',
            'is_published' => true,
        ]);

        File::ensureDirectoryExists(public_path('media/albums/'.$album->id));
        File::put(public_path('media/albums/'.$album->id.'/photo.jpg'), 'fake-image');

        $media = AlbumMedia::create([
            'album_id' => $album->id,
            'type' => 'image',
            'path' => 'media/albums/'.$album->id.'/photo.jpg',
            'title' => 'Photo',
            'sort_order' => 1,
        ]);

        $this->actingAs($this->admin())
            ->delete(route('admin.albums.media.destroy', [$album, $media]))
            ->assertRedirect();

        $this->assertDatabaseMissing('album_media', ['id' => $media->id]);
        $this->assertFalse(File::exists(public_path('media/albums/'.$album->id.'/photo.jpg')));
    }

    public function test_administrators_can_upload_edit_and_remove_videos(): void
    {
        $admin = $this->admin();
        $album = Album::create([
            'title' => 'Cold Room Installations',
            'slug' => 'cold-room-installations',
            'is_published' => true,
        ]);
        $otherAlbum = Album::create([
            'title' => 'Site Visits',
            'slug' => 'site-visits',
            'is_published' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.videos.index'))
            ->assertOk()
            ->assertSee('Gallery videos')
            ->assertSee('Manage Our Gallery')
            ->assertSee('No videos yet.');

        $this->actingAs($admin)
            ->post(route('admin.albums.media.store', $album), [
                'files' => [
                    UploadedFile::fake()->create('site-tour.mp4', 500, 'video/mp4'),
                ],
            ])
            ->assertRedirect();

        $this->assertSame(1, $album->media()->where('type', 'video')->count());

        $video = AlbumMedia::query()->where('type', 'video')->firstOrFail();

        $this->assertSame($album->id, $video->album_id);
        $this->assertSame('Site Tour', $video->title);
        $this->assertTrue(File::exists(public_path($video->path)));

        $this->actingAs($admin)
            ->get(route('admin.videos.index'))
            ->assertOk()
            ->assertSee('Site Tour');

        $this->actingAs($admin)
            ->get(route('admin.videos.edit', $video))
            ->assertOk()
            ->assertSee('Site Tour');

        $this->actingAs($admin)
            ->put(route('admin.videos.update', $video), [
                'title' => 'Updated site tour',
                'album_id' => $otherAlbum->id,
                'caption' => 'A quick walkthrough.',
                'sort_order' => 4,
            ])
            ->assertRedirect();

        $video->refresh();

        $this->assertSame('Updated site tour', $video->title);
        $this->assertSame($otherAlbum->id, $video->album_id);
        $this->assertSame('A quick walkthrough.', $video->caption);

        $path = $video->path;

        $this->actingAs($admin)
            ->delete(route('admin.videos.destroy', $video))
            ->assertRedirect(route('admin.albums.edit', $otherAlbum));

        $this->assertDatabaseMissing('album_media', ['id' => $video->id]);
        $this->assertFalse(File::exists(public_path($path)));
    }

    public function test_administrators_create_one_gallery_category_for_photos_and_videos(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)
            ->post(route('admin.albums.store'), [
                'title' => 'Client Walkthroughs',
                'is_published' => '1',
                'sort_order' => '3',
            ]);

        $gallery = Album::where('title', 'Client Walkthroughs')->firstOrFail();

        $response->assertRedirect(route('admin.albums.edit', $gallery));

        $this->assertSame(Album::KIND_GALLERY, $gallery->kind);
        $this->assertSame('client-walkthroughs', $gallery->slug);

        $this->actingAs($admin)
            ->get(route('admin.albums.index'))
            ->assertOk()
            ->assertSee('Our Gallery')
            ->assertSee('Client Walkthroughs');

        $this->actingAs($admin)
            ->get(route('admin.videos.index'))
            ->assertOk()
            ->assertSee('Client Walkthroughs')
            ->assertSee('Manage Our Gallery');

        $this->actingAs($admin)
            ->get(route('admin.albums.edit', $gallery))
            ->assertOk()
            ->assertSee('Client Walkthroughs')
            ->assertSee('Photos & videos', false)
            ->assertSeeText('Drag & drop photos and videos here');
    }

    public function test_videos_can_be_uploaded_to_any_gallery_category(): void
    {
        $album = Album::create([
            'title' => 'Photo Album',
            'slug' => 'photo-album',
            'is_published' => true,
        ]);

        $this->actingAs($this->admin())
            ->post(route('admin.albums.media.store', $album), [
                'files' => [
                    UploadedFile::fake()->create('clip.mp4', 500, 'video/mp4'),
                ],
            ])
            ->assertRedirect();

        $this->assertSame(1, $album->media()->where('type', 'video')->count());
    }

    public function test_deleting_an_album_removes_its_media_records(): void
    {
        $album = Album::create([
            'title' => 'Old Album',
            'slug' => 'old-album',
            'is_published' => true,
        ]);

        $album->media()->create([
            'type' => 'image',
            'path' => 'media/albums/1/photo.jpg',
            'sort_order' => 1,
        ]);

        $this->actingAs($this->admin())
            ->delete(route('admin.albums.destroy', $album))
            ->assertRedirect(route('admin.albums.index'));

        $this->assertDatabaseMissing('albums', ['id' => $album->id]);
        $this->assertDatabaseMissing('album_media', ['album_id' => $album->id]);
    }
}
