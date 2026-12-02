<?php

namespace App\Support;

use App\Models\Book;
use App\Models\Faq;
use App\Models\Office;
use App\Models\ProcessStep;
use App\Models\Project;
use App\Models\Reason;
use App\Models\Sector;
use App\Models\Service;
use App\Models\Stat;
use Illuminate\Support\Str;

class AdminResources
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        $icons = array_combine(
            [
                'snowflake', 'cube', 'wind', 'thermometer', 'bolt', 'bricks',
                'shield', 'wrench', 'sparkles', 'truck', 'clock', 'phone',
                'pin', 'check-circle', 'mail', 'whatsapp',
            ],
            [
                'Snowflake', 'Cube', 'Wind', 'Thermometer', 'Bolt', 'Bricks',
                'Shield', 'Wrench', 'Sparkles', 'Truck', 'Clock', 'Phone',
                'Location pin', 'Check circle', 'Mail', 'WhatsApp',
            ],
        );

        return [
            'services' => [
                'model' => Service::class,
                'label' => 'Services',
                'singular' => 'Service',
                'description' => 'Capabilities shown on the services page and homepage preview.',
                'search' => ['title', 'summary'],
                'columns' => [
                    ['key' => 'title', 'label' => 'Service', 'type' => 'strong'],
                    ['key' => 'icon', 'label' => 'Icon'],
                    ['key' => 'is_featured', 'label' => 'Featured', 'type' => 'boolean'],
                    ['key' => 'is_published', 'label' => 'Published', 'type' => 'boolean'],
                    ['key' => 'sort_order', 'label' => 'Order', 'type' => 'number'],
                ],
                'fields' => [
                    ['key' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => ['required', 'string', 'max:160']],
                    ['key' => 'slug', 'label' => 'URL slug', 'type' => 'slug', 'help' => 'Leave blank to generate it from the title.'],
                    ['key' => 'icon', 'label' => 'Icon', 'type' => 'select', 'options' => $icons, 'rules' => ['required', 'string', 'max:40']],
                    ['key' => 'summary', 'label' => 'Summary', 'type' => 'textarea', 'rows' => 3, 'rules' => ['required', 'string', 'max:500']],
                    ['key' => 'description', 'label' => 'Full description', 'type' => 'textarea', 'rows' => 8, 'rules' => ['nullable', 'string', 'max:10000']],
                    ['key' => 'features', 'label' => 'Feature list', 'type' => 'lines', 'rows' => 5, 'help' => 'One feature per line.'],
                    ['key' => 'image', 'label' => 'Service image', 'type' => 'image', 'rules' => ['image', 'max:4096']],
                    ['key' => 'is_featured', 'label' => 'Feature this service', 'type' => 'checkbox'],
                    ['key' => 'is_published', 'label' => 'Published', 'type' => 'checkbox', 'default' => true],
                    ['key' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:9999']],
                ],
            ],
            'projects' => [
                'model' => Project::class,
                'label' => 'Projects & gallery',
                'singular' => 'Project image',
                'description' => 'Images shown in the work gallery and lightbox.',
                'search' => ['title', 'category', 'caption'],
                'columns' => [
                    ['key' => 'image', 'label' => 'Image', 'type' => 'image'],
                    ['key' => 'title', 'label' => 'Title', 'type' => 'strong'],
                    ['key' => 'category', 'label' => 'Category'],
                    ['key' => 'is_published', 'label' => 'Published', 'type' => 'boolean'],
                    ['key' => 'sort_order', 'label' => 'Order', 'type' => 'number'],
                ],
                'fields' => [
                    ['key' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => ['required', 'string', 'max:160']],
                    ['key' => 'slug', 'label' => 'URL slug', 'type' => 'slug', 'help' => 'Used internally and for image links.'],
                    ['key' => 'category', 'label' => 'Category', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:80']],
                    ['key' => 'caption', 'label' => 'Caption', 'type' => 'textarea', 'rows' => 3, 'rules' => ['nullable', 'string', 'max:500']],
                    ['key' => 'alt', 'label' => 'Image alt text', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:255'], 'help' => 'Describe the image for screen readers and search engines.'],
                    ['key' => 'image', 'label' => 'Image', 'type' => 'image', 'rules' => ['image', 'max:4096'], 'required_on_create' => true],
                    ['key' => 'is_published', 'label' => 'Published', 'type' => 'checkbox', 'default' => true],
                    ['key' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:9999']],
                ],
            ],
            'books' => [
                'model' => Book::class,
                'label' => 'Books',
                'singular' => 'Book',
                'description' => 'Publications listed on the books page.',
                'search' => ['title', 'author', 'description'],
                'columns' => [
                    ['key' => 'cover_image', 'label' => 'Cover', 'type' => 'image'],
                    ['key' => 'title', 'label' => 'Title', 'type' => 'strong'],
                    ['key' => 'author', 'label' => 'Author'],
                    ['key' => 'price', 'label' => 'Price', 'type' => 'price'],
                    ['key' => 'is_published', 'label' => 'Published', 'type' => 'boolean'],
                    ['key' => 'sort_order', 'label' => 'Order', 'type' => 'number'],
                ],
                'fields' => [
                    ['key' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => ['required', 'string', 'max:180']],
                    ['key' => 'slug', 'label' => 'URL slug', 'type' => 'slug', 'help' => 'Leave blank to generate it from the title.'],
                    ['key' => 'author', 'label' => 'Author', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:160']],
                    ['key' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rows' => 8, 'rules' => ['nullable', 'string', 'max:10000']],
                    ['key' => 'cover_image', 'label' => 'Cover image', 'type' => 'image', 'rules' => ['image', 'max:4096']],
                    ['key' => 'price', 'label' => 'Price', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:80'], 'help' => 'Enter numbers only, e.g. 5000 — the site displays it as ₦5,000. Free text like “Enquire” is also allowed.'],
                    ['key' => 'purchase_url', 'label' => 'Purchase / download URL', 'type' => 'url', 'rules' => ['nullable', 'url', 'max:500'], 'help' => 'Optional external checkout or download link.'],
                    ['key' => 'pdf', 'label' => 'PDF file', 'type' => 'pdf', 'rules' => ['mimes:pdf', 'max:20480'], 'help' => 'Upload the book PDF (max 20MB). It is stored privately and emailed to buyers once you approve their order.'],
                    ['key' => 'is_featured', 'label' => 'Feature this book', 'type' => 'checkbox'],
                    ['key' => 'is_published', 'label' => 'Published', 'type' => 'checkbox', 'default' => true],
                    ['key' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:9999']],
                ],
            ],
            'faqs' => [
                'model' => Faq::class,
                'label' => 'FAQs',
                'singular' => 'FAQ',
                'description' => 'Questions shown on the FAQ page and homepage preview.',
                'search' => ['question', 'answer'],
                'columns' => [
                    ['key' => 'question', 'label' => 'Question', 'type' => 'strong'],
                    ['key' => 'is_published', 'label' => 'Published', 'type' => 'boolean'],
                    ['key' => 'sort_order', 'label' => 'Order', 'type' => 'number'],
                ],
                'fields' => [
                    ['key' => 'question', 'label' => 'Question', 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
                    ['key' => 'answer', 'label' => 'Answer', 'type' => 'textarea', 'rows' => 6, 'rules' => ['required', 'string', 'max:5000']],
                    ['key' => 'is_published', 'label' => 'Published', 'type' => 'checkbox', 'default' => true],
                    ['key' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:9999']],
                ],
            ],
            'offices' => [
                'model' => Office::class,
                'label' => 'Offices',
                'singular' => 'Office',
                'description' => 'Addresses and phone numbers shown in contact areas.',
                'search' => ['city', 'label', 'address'],
                'columns' => [
                    ['key' => 'city', 'label' => 'City', 'type' => 'strong'],
                    ['key' => 'address', 'label' => 'Address'],
                    ['key' => 'phone_display', 'label' => 'Phone'],
                    ['key' => 'is_published', 'label' => 'Published', 'type' => 'boolean'],
                    ['key' => 'sort_order', 'label' => 'Order', 'type' => 'number'],
                ],
                'fields' => [
                    ['key' => 'city', 'label' => 'City', 'type' => 'text', 'rules' => ['required', 'string', 'max:80']],
                    ['key' => 'label', 'label' => 'Display label', 'type' => 'text', 'rules' => ['required', 'string', 'max:120'], 'help' => 'For example: Lagos · Head office.'],
                    ['key' => 'address', 'label' => 'Address', 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
                    ['key' => 'phone', 'label' => 'Phone (dial format)', 'type' => 'text', 'rules' => ['required', 'string', 'max:30']],
                    ['key' => 'phone_display', 'label' => 'Phone (display format)', 'type' => 'text', 'rules' => ['required', 'string', 'max:30']],
                    ['key' => 'map_url', 'label' => 'Google Maps URL', 'type' => 'url', 'rules' => ['nullable', 'url', 'max:500']],
                    ['key' => 'is_published', 'label' => 'Published', 'type' => 'checkbox', 'default' => true],
                    ['key' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:9999']],
                ],
            ],
            'stats' => [
                'model' => Stat::class,
                'label' => 'Stats',
                'singular' => 'Stat',
                'description' => 'The four numbers displayed beneath the hero.',
                'search' => ['value', 'label', 'detail'],
                'columns' => [
                    ['key' => 'value', 'label' => 'Value', 'type' => 'strong'],
                    ['key' => 'label', 'label' => 'Label'],
                    ['key' => 'detail', 'label' => 'Detail'],
                    ['key' => 'sort_order', 'label' => 'Order', 'type' => 'number'],
                ],
                'fields' => [
                    ['key' => 'value', 'label' => 'Value', 'type' => 'text', 'rules' => ['required', 'string', 'max:30'], 'help' => 'For example: 2017, 06 or 100%.'],
                    ['key' => 'label', 'label' => 'Label', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
                    ['key' => 'detail', 'label' => 'Detail', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:120']],
                    ['key' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:9999']],
                ],
            ],
            'process' => [
                'model' => ProcessStep::class,
                'label' => 'Process steps',
                'singular' => 'Process step',
                'description' => 'The numbered steps shown in the process section.',
                'search' => ['title', 'description'],
                'columns' => [
                    ['key' => 'title', 'label' => 'Step', 'type' => 'strong'],
                    ['key' => 'description', 'label' => 'Description'],
                    ['key' => 'sort_order', 'label' => 'Order', 'type' => 'number'],
                ],
                'fields' => [
                    ['key' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => ['required', 'string', 'max:160']],
                    ['key' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rows' => 4, 'rules' => ['required', 'string', 'max:2000']],
                    ['key' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:9999']],
                ],
            ],
            'reasons' => [
                'model' => Reason::class,
                'label' => 'Why JBSD',
                'singular' => 'Reason',
                'description' => 'The reasons listed on the about section.',
                'search' => ['title', 'text'],
                'columns' => [
                    ['key' => 'title', 'label' => 'Reason', 'type' => 'strong'],
                    ['key' => 'text', 'label' => 'Description'],
                    ['key' => 'sort_order', 'label' => 'Order', 'type' => 'number'],
                ],
                'fields' => [
                    ['key' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => ['required', 'string', 'max:160']],
                    ['key' => 'text', 'label' => 'Description', 'type' => 'textarea', 'rows' => 4, 'rules' => ['required', 'string', 'max:2000']],
                    ['key' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:9999']],
                ],
            ],
            'sectors' => [
                'model' => Sector::class,
                'label' => 'Sectors',
                'singular' => 'Sector',
                'description' => 'Industry chips displayed on the about page.',
                'search' => ['name'],
                'columns' => [
                    ['key' => 'name', 'label' => 'Sector', 'type' => 'strong'],
                    ['key' => 'sort_order', 'label' => 'Order', 'type' => 'number'],
                ],
                'fields' => [
                    ['key' => 'name', 'label' => 'Sector name', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
                    ['key' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:9999']],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function get(string $key): ?array
    {
        return self::all()[$key] ?? null;
    }

    /**
     * @param  array<string, mixed>  $definition
     */
    public static function titleField(array $definition): string
    {
        foreach ($definition['columns'] as $column) {
            if (($column['type'] ?? null) === 'strong') {
                return $column['key'];
            }
        }

        return $definition['fields'][0]['key'] ?? 'id';
    }

    /**
     * @param  array<string, mixed>  $definition
     */
    public static function slugSource(array $definition): string
    {
        return self::titleField($definition);
    }

    /**
     * @param  array<string, mixed>  $field
     */
    public static function fieldRules(array $field, bool $creating): array
    {
        $type = $field['type'] ?? 'text';
        $rules = $field['rules'] ?? [];

        if (in_array($type, ['image', 'video'], true)) {
            $required = $creating && ($field['required_on_create'] ?? false);

            return array_merge([$required ? 'required' : 'nullable'], $rules);
        }

        if ($type === 'slug') {
            return ['nullable', 'string', 'max:180'];
        }

        if ($type === 'lines') {
            return ['nullable', 'string', 'max:10000'];
        }

        if ($type === 'checkbox') {
            return [];
        }

        if ($type === 'number') {
            return $rules ?: ['nullable', 'integer', 'min:0', 'max:9999'];
        }

        return $rules ?: ['nullable', 'string', 'max:2000'];
    }

    public static function slugify(string $value): string
    {
        return Str::slug($value) ?: Str::lower(Str::random(8));
    }
}
