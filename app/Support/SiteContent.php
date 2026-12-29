<?php

namespace App\Support;

use App\Models\Album;
use App\Models\AlbumMedia;
use App\Models\Book;
use App\Models\Faq;
use App\Models\Office;
use App\Models\ProcessStep;
use App\Models\Project;
use App\Models\Reason;
use App\Models\Sector;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Stat;
use Throwable;

class SiteContent
{
    private ?array $data = null;

    /**
     * @var array<string, string|null>
     */
    private array $settings = [];

    /**
     * @var array<string, string|null>
     */
    private array $defaults = [];

    /**
     * @return array<string, mixed>
     */
    public function get(): array
    {
        return $this->data ??= $this->build();
    }

    /**
     * @return array<string, mixed>
     */
    private function build(): array
    {
        $this->defaults = SiteSettings::defaults();

        try {
            $this->settings = Setting::values();

            $services = Service::published()->ordered()->get()
                ->map(fn (Service $service) => [
                    'title' => $service->title,
                    'slug' => $service->slug,
                    'icon' => $service->icon,
                    'summary' => $service->summary,
                    'description' => $service->description,
                    'features' => $service->features ?? [],
                    'image' => $service->image,
                    'is_featured' => $service->is_featured,
                ])->all();

            $gallery = Project::published()->ordered()->get()
                ->map(fn (Project $project) => [
                    'title' => $project->title,
                    'slug' => $project->slug,
                    'image' => $project->image,
                    'category' => $project->category,
                    'caption' => $project->caption,
                    'alt' => $project->alt,
                ])->all();

            $albums = Album::published()
                ->ordered()
                ->with('media')
                ->get()
                ->groupBy(fn (Album $album) => strtolower(trim($album->title)))
                ->map(function ($group) {
                    $album = $group->first();

                    $media = $group
                        ->flatMap(fn (Album $album) => $album->media->map(fn (AlbumMedia $item) => [
                            'id' => $item->id,
                            'type' => $item->type,
                            'path' => $item->path,
                            'url' => asset($item->path),
                            'title' => $item->title ?: $album->title,
                            'caption' => $item->caption,
                            'alt' => $item->alt ?: ($item->title ?: $album->title),
                            'sort_order' => $item->sort_order,
                            'views' => (int) $item->views,
                        ]))
                        ->sortBy([['sort_order', 'asc'], ['id', 'asc']])
                        ->values();

                    $photos = $media->where('type', 'image')->values();
                    $videos = $media->where('type', 'video')->values();

                    $cover = $group->first(fn (Album $album) => filled($album->cover_image))?->cover_image
                        ?? ($photos->first()['path'] ?? null);

                    return [
                        'title' => $album->title,
                        'slug' => $album->slug,
                        'slugs' => $group->pluck('slug')->all(),
                        'description' => $group->first(fn (Album $album) => filled($album->description))?->description,
                        'cover' => $cover,
                        'thumbnail' => $photos->first()['path'] ?? $cover,
                        'media' => $media->all(),
                        'photos' => $photos->all(),
                        'videos' => $videos->all(),
                    ];
                })
                ->filter(fn (array $album) => count($album['media']) > 0)
                ->values()
                ->all();

            $books = Book::published()->ordered()->get()
                ->map(fn (Book $book) => [
                    'title' => $book->title,
                    'slug' => $book->slug,
                    'author' => $book->author,
                    'description' => $book->description,
                    'cover_image' => $book->cover_image,
                    'price' => $book->price,
                    'purchase_url' => $book->purchase_url,
                    'pdf' => $book->pdf,
                    'is_featured' => $book->is_featured,
                ])->all();

            $faqs = Faq::published()->ordered()->get()
                ->map(fn (Faq $faq) => [
                    'question' => $faq->question,
                    'answer' => $faq->answer,
                ])->all();

            $offices = Office::published()->ordered()->get()
                ->map(fn (Office $office) => [
                    'city' => $office->city,
                    'label' => $office->label,
                    'address' => $office->address,
                    'phone' => $office->phone,
                    'phone_display' => $office->phone_display,
                    'map' => $office->map_url,
                ])->all();

            $stats = Stat::ordered()->get()
                ->map(fn (Stat $stat) => [
                    'value' => $stat->value,
                    'label' => $stat->label,
                    'detail' => $stat->detail,
                ])->all();

            $process = ProcessStep::ordered()->get()
                ->values()
                ->map(fn (ProcessStep $step, int $index) => [
                    'step' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                    'title' => $step->title,
                    'text' => $step->description,
                ])->all();

            $reasons = Reason::ordered()->get()
                ->map(fn (Reason $reason) => [
                    'title' => $reason->title,
                    'text' => $reason->text,
                ])->all();

            $sectors = Sector::ordered()->pluck('name')->all();
        } catch (Throwable) {
            return $this->fallback();
        }

        return $this->payload(compact(
            'services',
            'gallery',
            'albums',
            'books',
            'faqs',
            'offices',
            'stats',
            'process',
            'reasons',
            'sectors',
        ));
    }

    /**
     * Build the payload from the original configuration when the database is unavailable.
     *
     * @return array<string, mixed>
     */
    private function fallback(): array
    {
        $site = config('site');

        $services = collect($site['services'])->map(fn (array $service) => [
            ...$service,
            'slug' => str($service['title'])->slug()->toString(),
            'description' => $service['description'] ?? null,
            'image' => $service['image'] ?? null,
            'is_featured' => false,
        ])->all();

        $gallery = collect($site['gallery'])->map(fn (array $project) => [
            'title' => $project['title'],
            'slug' => str($project['title'])->slug()->toString(),
            'image' => $project['image'],
            'category' => $project['category'],
            'caption' => $project['caption'],
            'alt' => $project['alt'],
        ])->all();

        $process = collect($site['process'])->map(fn (array $step) => [
            'step' => $step['step'],
            'title' => $step['title'],
            'text' => $step['text'],
        ])->all();

        $offices = collect($site['offices'])->map(fn (array $office) => [
            ...$office,
            'map' => $office['map'] ?? null,
        ])->all();

        return $this->payload([
            'services' => $services,
            'gallery' => $gallery,
            'albums' => [],
            'books' => [],
            'faqs' => $site['faqs'],
            'offices' => $offices,
            'stats' => $site['stats'],
            'process' => $process,
            'reasons' => $site['reasons'],
            'sectors' => $site['sectors'],
        ]);
    }

    /**
     * @param  array<string, array<int, mixed>>  $content
     * @return array<string, mixed>
     */
    private function payload(array $content): array
    {
        return [
            'name' => $this->value('name'),
            'legal_name' => $this->value('legal_name'),
            'tagline' => $this->value('tagline'),
            'description' => $this->value('description'),
            'bn' => $this->value('bn'),
            'crbn' => $this->value('crbn'),
            'founded' => $this->value('founded'),
            'registered_address' => $this->value('registered_address'),
            'phones' => $this->lines('phones'),
            'primary_phone' => $this->value('primary_phone'),
            'primary_phone_display' => $this->value('primary_phone_display'),
            'whatsapp' => $this->value('whatsapp'),
            'whatsapp_message' => $this->value('whatsapp_message'),
            'emails' => $this->lines('emails'),
            'primary_email' => $this->value('primary_email'),
            'socials' => array_values(array_filter([
                ['name' => 'facebook', 'label' => 'Facebook', 'url' => $this->value('social_facebook')],
                ['name' => 'instagram', 'label' => 'Instagram', 'url' => $this->value('social_instagram')],
                ['name' => 'tiktok', 'label' => 'TikTok', 'url' => $this->value('social_tiktok')],
            ], fn (array $social) => filled($social['url']))),
            'hours' => $this->value('hours'),
            'ticker' => $this->lines('ticker'),
            'nav' => $this->nav(),
            'stats' => $content['stats'],
            'services' => $content['services'],
            'gallery' => $content['gallery'],
            'albums' => $content['albums'],
            'books' => $content['books'],
            'offices' => $content['offices'],
            'reasons' => $content['reasons'],
            'sectors' => $content['sectors'],
            'process' => $content['process'],
            'faqs' => $content['faqs'],
            'hero' => [
                'line_1' => $this->value('hero_line_1'),
                'line_2' => $this->value('hero_line_2'),
                'description' => $this->value('hero_description'),
                'video' => $this->value('hero_video'),
                'poster' => $this->value('hero_poster'),
            ],
            'about' => [
                'story_1' => $this->value('about_story_1'),
                'story_2' => $this->value('about_story_2'),
            ],
            'brand_film' => [
                'title' => $this->value('brand_film_title'),
                'caption' => $this->value('brand_film_caption'),
                'video' => $this->value('brand_film_video'),
                'poster' => $this->value('brand_film_poster'),
            ],
            'books_intro' => $this->value('books_intro'),
            'payment' => [
                'bank_name' => $this->value('bank_name'),
                'account_name' => $this->value('account_name'),
                'account_number' => $this->value('account_number'),
                'instructions' => $this->value('payment_instructions'),
            ],
            'og_image' => $this->value('og_image'),
        ];
    }

    /**
     * @return array<int, array{label: string, href: string, active: string}>
     */
    private function nav(): array
    {
        return [
            ['label' => 'Home', 'href' => route('home'), 'active' => 'home'],
            ['label' => 'About', 'href' => route('about'), 'active' => 'about'],
            ['label' => 'Services', 'href' => route('services.index'), 'active' => 'services.*'],
            ['label' => 'Our work', 'href' => route('work'), 'active' => 'work'],
            ['label' => 'Our Gallery', 'href' => route('gallery'), 'active' => 'gallery*'],
            ['label' => 'Books', 'href' => route('books.index'), 'active' => 'books.*'],
            ['label' => 'FAQ', 'href' => route('faq'), 'active' => 'faq'],
            ['label' => 'Contact', 'href' => route('contact'), 'active' => 'contact*'],
        ];
    }

    private function value(string $key): ?string
    {
        $value = $this->settings[$key] ?? null;

        if ($value !== null && $value !== '') {
            return $value;
        }

        return $this->defaults[$key] ?? null;
    }

    /**
     * @return array<int, string>
     */
    private function lines(string $key): array
    {
        $raw = $this->settings[$key] ?? null;

        if (! is_string($raw) || trim($raw) === '') {
            $raw = $this->defaults[$key] ?? '[]';
        }

        $decoded = json_decode($raw, true);

        if (is_array($decoded)) {
            return array_values(array_filter(
                array_map(fn ($value) => trim((string) $value), $decoded),
                fn (string $value) => $value !== '',
            ));
        }

        return array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $raw) ?: []),
            fn (string $value) => $value !== '',
        ));
    }
}
