@extends('layouts.app')

@section('title', 'Our Work — Cold Room & HVAC Capabilities in Nigeria — '.$site['name'])
@section('description', 'Installation imagery, credentials and capability highlights from JBSD International — cold rooms, ice block production, climate systems and building works.')

@section('content')
    @include('partials.work', ['headingTag' => 'h1'])
    @include('partials.cta')
@endsection
