@extends('layouts.app')

@section('title', 'About JBSD International — Engineering in Nigeria Since '.$site['founded'])
@section('description', $site['about']['story_1'])

@section('content')
    @include('partials.about', ['headingTag' => 'h1'])
    @include('partials.process')
    @include('partials.cta')
@endsection
