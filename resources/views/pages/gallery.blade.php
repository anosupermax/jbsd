@extends('layouts.app')

@section('title', 'Our Gallery — Photos & Videos — '.$site['name'])
@section('description', 'Browse JBSD International photos and videos by category — cold rooms, ice block production, climate systems and building works.')

@section('content')
    @include('partials.gallery', ['headingTag' => 'h1'])
    @include('partials.cta')
@endsection
