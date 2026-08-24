@extends('layouts.shine')

@section('shine-content')
    @include('components.shine-startups-hero')
    @include('components.shine-featured-startup', ['featured' => $featured])
    @include('components.shine-startups-grid', ['categories' => $categories, 'startups' => $startups])
    @include('components.shine-startups-cta')
@endsection
