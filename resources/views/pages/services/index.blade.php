@extends('layouts.app')

@section('title', 'Cold Room, HVAC & Engineering Services — '.$site['name'])
@section('description', 'Refrigeration, cold rooms, ice block machines, air conditioning, fabrication and building materials — engineered, installed and maintained by JBSD International.')

@section('content')
    @include('partials.services', ['headingTag' => 'h1'])
    @include('partials.process', ['compact' => true])
    @include('partials.cta')
@endsection
