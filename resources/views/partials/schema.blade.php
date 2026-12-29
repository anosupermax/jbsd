@php
    $primaryOffice = $site['offices'][0] ?? null;

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        'name' => $site['legal_name'],
        'alternateName' => $site['name'],
        'description' => $site['description'],
        'slogan' => $site['tagline'],
        'url' => route('home'),
        'telephone' => '+234'.substr($site['primary_phone'], 1),
        'email' => $site['primary_email'],
        'foundingDate' => $site['founded'],
        'identifier' => 'BN '.$site['bn'],
        'image' => asset($site['og_image']),
        'logo' => asset('media/images/jbsd-international-logo.png'),
        'sameAs' => array_values(array_map(fn (array $social) => $social['url'], $site['socials'] ?? [])),
        'priceRange' => '₦₦',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $primaryOffice['address'] ?? '12, Oriade Street, Ajao Estate',
            'addressLocality' => $primaryOffice['city'] ?? 'Lagos',
            'addressRegion' => $primaryOffice['city'] ?? 'Lagos',
            'addressCountry' => 'NG',
        ],
        'department' => array_map(fn (array $office) => [
            '@type' => 'LocalBusiness',
            'name' => 'JBSD International — '.$office['city'].' Office',
            'telephone' => '+234'.substr($office['phone'], 1),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $office['address'],
                'addressLocality' => $office['city'],
                'addressCountry' => 'NG',
            ],
        ], $site['offices']),
        'areaServed' => [
            '@type' => 'Country',
            'name' => 'Nigeria',
        ],
        'openingHoursSpecification' => [
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                'opens' => '08:00',
                'closes' => '18:00',
            ],
        ],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'Engineering services',
            'itemListElement' => array_map(fn (array $service) => [
                '@type' => 'Offer',
                'itemOffered' => [
                    '@type' => 'Service',
                    'name' => $service['title'],
                    'description' => $service['summary'],
                ],
            ], $site['services']),
        ],
    ];
@endphp

<script type="application/ld+json">
    {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
