@extends('layouts.app')

@section('title', $site['name'].' — Cold Rooms, Climate Systems & Building Materials in Nigeria')
@section('description', $site['description'])

@section('content')
    @include('partials.hero')
    @include('partials.ticker')
    @include('partials.home.services')
    @include('partials.gallery', ['preview' => true, 'limit' => 8])
    @include('partials.home.about')
    @include('partials.process')
    @include('partials.faq', ['limit' => 4, 'preview' => true])
    @include('partials.cta')
@endsection
