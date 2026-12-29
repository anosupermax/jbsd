<?php

namespace App\Support;

class SiteSettings
{
    /**
     * @return array<string, string|null>
     */
    public static function defaults(): array
    {
        $site = config('site');

        return [
            'name' => $site['name'],
            'legal_name' => $site['legal_name'],
            'tagline' => $site['tagline'],
            'description' => $site['description'],
            'bn' => $site['bn'],
            'crbn' => $site['crbn'],
            'founded' => $site['founded'],
            'registered_address' => $site['offices'][0]['address'] ?? '',
            'social_facebook' => $site['socials']['facebook'] ?? null,
            'social_instagram' => $site['socials']['instagram'] ?? null,
            'social_tiktok' => $site['socials']['tiktok'] ?? null,
            'phones' => self::encode($site['phones']),
            'primary_phone' => $site['primary_phone'],
            'primary_phone_display' => $site['primary_phone_display'],
            'whatsapp' => $site['whatsapp'],
            'whatsapp_message' => $site['whatsapp_message'],
            'emails' => self::encode($site['emails']),
            'primary_email' => $site['primary_email'],
            'hours' => $site['hours'],
            'ticker' => self::encode($site['ticker']),
            'hero_line_1' => 'Engineering cold.',
            'hero_line_2' => 'Preserving freshness.',
            'hero_description' => 'We design, build and maintain cold rooms, ice block machines and climate systems — and supply the building materials that keep projects moving. One engineering partner, from first survey to final service call.',
            'hero_video' => 'media/video/jbsd-showcase.mp4',
            'hero_poster' => 'media/images/jbsd-brand-film.jpg',
            'about_story_1' => 'JBSD International is a Nigerian engineering services company registered with the Corporate Affairs Commission (BN '.$site['bn'].') in '.$site['founded'].'. From our Lagos, Abuja and Ibadan offices, we plan, fabricate, install and maintain refrigeration and climate systems — and supply trusted building materials.',
            'about_story_2' => 'Our work sits where uptime matters: cold rooms, blast freezers, processing rooms, ice block production and air conditioning. Every project gets the same discipline — thoughtful engineering, a clean installation and a team that answers the phone after handover.',
            'brand_film_title' => 'JBSD International — brand film',
            'brand_film_caption' => 'A visual study in cold precision. Best experienced with sound.',
            'brand_film_video' => 'media/video/jbsd-showcase.mp4',
            'brand_film_poster' => 'media/images/jbsd-brand-film.jpg',
            'books_intro' => 'Technical guides, field handbooks and company publications from the JBSD engineering team.',
            'bank_name' => '',
            'account_name' => $site['legal_name'],
            'account_number' => '',
            'payment_instructions' => 'Transfer the total to the account above and use your order reference as the transfer description. Your book will be emailed to you as soon as payment is confirmed.',
            'og_image' => 'media/images/og-jbsd.jpg',
        ];
    }

    /**
     * @return array<int, array{title: string, description: string, fields: array<int, array<string, mixed>>}>
     */
    public static function groups(): array
    {
        return [
            [
                'title' => 'General',
                'description' => 'Business identity and the default metadata used across the site.',
                'fields' => [
                    ['key' => 'name', 'label' => 'Site name', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
                    ['key' => 'legal_name', 'label' => 'Legal name', 'type' => 'text', 'rules' => ['required', 'string', 'max:180']],
                    ['key' => 'tagline', 'label' => 'Tagline', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:180']],
                    ['key' => 'description', 'label' => 'Site description', 'type' => 'textarea', 'rows' => 4, 'rules' => ['nullable', 'string', 'max:1000']],
                    ['key' => 'bn', 'label' => 'CAC business name number', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:40']],
                    ['key' => 'crbn', 'label' => 'CRBN', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:40']],
                    ['key' => 'founded', 'label' => 'Year founded', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:10']],
                    ['key' => 'registered_address', 'label' => 'Registered address', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:255']],
                ],
            ],
            [
                'title' => 'Homepage hero',
                'description' => 'Headline, supporting copy and background media for the homepage.',
                'fields' => [
                    ['key' => 'hero_line_1', 'label' => 'Headline — first line', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
                    ['key' => 'hero_line_2', 'label' => 'Headline — second line', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
                    ['key' => 'hero_description', 'label' => 'Supporting paragraph', 'type' => 'textarea', 'rows' => 4, 'rules' => ['nullable', 'string', 'max:1000']],
                    ['key' => 'hero_poster', 'label' => 'Hero poster image', 'type' => 'image', 'rules' => ['nullable', 'image', 'max:4096']],
                    ['key' => 'hero_video', 'label' => 'Hero background video', 'type' => 'video', 'rules' => ['nullable', 'mimetypes:video/mp4,video/webm', 'max:51200'], 'help' => 'MP4 or WebM. Keep the existing film if you do not want to replace it.'],
                ],
            ],
            [
                'title' => 'About page',
                'description' => 'The two story paragraphs shown on the about page and homepage preview.',
                'fields' => [
                    ['key' => 'about_story_1', 'label' => 'Story — paragraph one', 'type' => 'textarea', 'rows' => 4, 'rules' => ['required', 'string', 'max:2000']],
                    ['key' => 'about_story_2', 'label' => 'Story — paragraph two', 'type' => 'textarea', 'rows' => 4, 'rules' => ['nullable', 'string', 'max:2000']],
                ],
            ],
            [
                'title' => 'Brand film',
                'description' => 'The film shown in the hero and video lightbox.',
                'fields' => [
                    ['key' => 'brand_film_title', 'label' => 'Film title', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:160']],
                    ['key' => 'brand_film_caption', 'label' => 'Film caption', 'type' => 'textarea', 'rows' => 3, 'rules' => ['nullable', 'string', 'max:500']],
                    ['key' => 'brand_film_poster', 'label' => 'Film poster image', 'type' => 'image', 'rules' => ['nullable', 'image', 'max:4096']],
                    ['key' => 'brand_film_video', 'label' => 'Film video', 'type' => 'video', 'rules' => ['nullable', 'mimetypes:video/mp4,video/webm', 'max:51200']],
                ],
            ],
            [
                'title' => 'Books page',
                'description' => 'Intro copy for the books and publications page.',
                'fields' => [
                    ['key' => 'books_intro', 'label' => 'Books introduction', 'type' => 'textarea', 'rows' => 4, 'rules' => ['nullable', 'string', 'max:1000']],
                ],
            ],
            [
                'title' => 'Book payments',
                'description' => 'Bank account details shown to buyers. Orders appear in the admin once a buyer submits their email.',
                'fields' => self::paymentFields(),
            ],
            [
                'title' => 'Contact details',
                'description' => 'Phone numbers, email addresses, WhatsApp and opening hours.',
                'fields' => [
                    ['key' => 'primary_phone', 'label' => 'Primary phone (dial format)', 'type' => 'text', 'rules' => ['required', 'string', 'max:30']],
                    ['key' => 'primary_phone_display', 'label' => 'Primary phone (display format)', 'type' => 'text', 'rules' => ['required', 'string', 'max:30']],
                    ['key' => 'whatsapp', 'label' => 'WhatsApp number', 'type' => 'text', 'help' => 'International format without +, e.g. 2348036572584.', 'rules' => ['nullable', 'string', 'max:30']],
                    ['key' => 'whatsapp_message', 'label' => 'WhatsApp prefill message', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:300']],
                    ['key' => 'primary_email', 'label' => 'Primary email', 'type' => 'email', 'rules' => ['required', 'email', 'max:150']],
                    ['key' => 'hours', 'label' => 'Opening hours', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:160']],
                    ['key' => 'phones', 'label' => 'All phone numbers', 'type' => 'lines', 'rows' => 4, 'help' => 'One number per line.'],
                    ['key' => 'emails', 'label' => 'All email addresses', 'type' => 'lines', 'rows' => 3, 'help' => 'One email per line.'],
                ],
            ],
            [
                'title' => 'Social media',
                'description' => 'Profile links shown with the social media icons in the website footer.',
                'fields' => [
                    ['key' => 'social_facebook', 'label' => 'Facebook URL', 'type' => 'text', 'rules' => ['nullable', 'url', 'max:500']],
                    ['key' => 'social_instagram', 'label' => 'Instagram URL', 'type' => 'text', 'rules' => ['nullable', 'url', 'max:500']],
                    ['key' => 'social_tiktok', 'label' => 'TikTok URL', 'type' => 'text', 'rules' => ['nullable', 'url', 'max:500']],
                ],
            ],
            [
                'title' => 'Marquee ticker',
                'description' => 'The scrolling capability list beneath the hero.',
                'fields' => [
                    ['key' => 'ticker', 'label' => 'Ticker items', 'type' => 'lines', 'rows' => 8, 'help' => 'One item per line.'],
                ],
            ],
            [
                'title' => 'SEO & sharing',
                'description' => 'Social sharing image used when pages are linked online.',
                'fields' => [
                    ['key' => 'og_image', 'label' => 'Default sharing image', 'type' => 'image', 'rules' => ['nullable', 'image', 'max:4096'], 'help' => 'Best at 1200 × 630 pixels.'],
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function paymentFields(): array
    {
        return [
            ['key' => 'bank_name', 'label' => 'Bank name', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:120']],
            ['key' => 'account_name', 'label' => 'Account name', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:160']],
            ['key' => 'account_number', 'label' => 'Account number', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:40']],
            ['key' => 'payment_instructions', 'label' => 'Payment instructions', 'type' => 'textarea', 'rows' => 4, 'rules' => ['nullable', 'string', 'max:1000']],
        ];
    }

    /**
     * @param  array<int, string>  $values
     */
    private static function encode(array $values): string
    {
        return json_encode(array_values($values), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '[]';
    }
}
