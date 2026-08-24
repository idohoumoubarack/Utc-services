@extends('layouts.academy')

@section('academy-content')
    @include('components.gallery-hero', ['stats' => $stats])
    @include('components.gallery-albums', ['albums' => $albums, 'categories' => $categories])
    @include('components.gallery-cta')
@endsection
