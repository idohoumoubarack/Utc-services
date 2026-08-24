@extends('layouts.shine')

@section('shine-content')
    @include('components.shine-events-hero')
    @include('components.shine-events-upcoming', ['categories' => $categories, 'upcomingEvents' => $upcomingEvents])
    @include('components.shine-events-past', ['pastEvents' => $pastEvents])
    @include('components.shine-events-cta')
@endsection