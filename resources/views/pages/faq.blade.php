@extends('layouts.app')

@section('title', 'Cold Room & HVAC FAQs — '.$site['name'])
@section('description', 'Answers to common questions about cold rooms, ice block machines, installation, coverage and project quotes.')

@section('content')
    @include('partials.faq', ['headingTag' => 'h1'])
    @include('partials.cta')
@endsection

@push('schema')
    @php
        $faqSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn (array $faq) => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer'],
                ],
            ], $site['faqs']),
        ];
    @endphp

    <script type="application/ld+json">
        {!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
@endpush
