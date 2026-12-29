<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Faq;
use App\Models\Service;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_primary_pages_render(): void
    {
        foreach ([
            route('home'),
            route('services.index'),
            route('work'),
            route('gallery'),
            route('about'),
            route('books.index'),
            route('faq'),
            route('contact'),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_primary_pages_expose_exactly_one_h1(): void
    {
        foreach ([
            route('home'),
            route('services.index'),
            route('work'),
            route('gallery'),
            route('about'),
            route('books.index'),
            route('faq'),
            route('contact'),
        ] as $url) {
            $response = $this->get($url)->assertOk();

            $this->assertSame(
                1,
                substr_count($response->getContent(), '<h1'),
                "{$url} should contain exactly one <h1>."
            );
        }
    }

    public function test_legacy_videos_page_redirects_to_the_gallery(): void
    {
        $this->get(route('videos'))->assertRedirect(route('gallery'));
    }

    public function test_service_detail_page_renders(): void
    {
        $service = Service::published()->ordered()->firstOrFail();

        $this->get(route('services.show', $service))
            ->assertOk()
            ->assertSee($service->title)
            ->assertSee('What we deliver.');
    }

    public function test_page_titles_are_html_escaped_once(): void
    {
        $service = Service::where('slug', 'blast-freezers-processing-rooms')->firstOrFail();

        $response = $this->get(route('services.show', $service))->assertOk();

        $response->assertSee('<title>Blast Freezers &amp; Processing Rooms', false);
        $response->assertDontSee('&amp;amp;', false);
    }

    public function test_unpublished_services_are_not_public(): void
    {
        $service = Service::published()->firstOrFail();
        $service->update(['is_published' => false]);

        $this->get(route('services.show', $service))->assertNotFound();
    }

    public function test_book_detail_page_renders(): void
    {
        $book = Book::create([
            'title' => 'Cold Chain Field Notes',
            'slug' => 'cold-chain-field-notes',
            'author' => 'JBSD Engineering',
            'description' => 'A practical handbook for cold room operators.',
            'price' => '₦7,500',
            'is_published' => true,
        ]);

        $this->get(route('books.show', $book))
            ->assertOk()
            ->assertSee('Cold Chain Field Notes')
            ->assertSee('A practical handbook for cold room operators.');
    }

    public function test_social_media_links_are_shown_in_the_footer(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('https://www.tiktok.com/@jbsdinterlink', false)
            ->assertSee('https://www.instagram.com/invites/contact/', false)
            ->assertSee('https://www.facebook.com/share/1H3hGcuXHk/', false)
            ->assertSee('Visit JBSD International on TikTok', false)
            ->assertSee('Visit JBSD International on Instagram', false)
            ->assertSee('Visit JBSD International on Facebook', false);
    }

    public function test_faq_page_includes_structured_data(): void
    {
        $faq = Faq::published()->ordered()->firstOrFail();

        $this->get(route('faq'))
            ->assertOk()
            ->assertSee('FAQPage')
            ->assertSee($faq->question);
    }
}
