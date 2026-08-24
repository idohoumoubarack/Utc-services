@extends('layouts.shine')

@section('shine-content')
    @include('components.shine-resources-hero')
    @include('components.shine-featured-post', ['featured' => $featured])
    @include('components.shine-resources-grid', ['categories' => $categories, 'articles' => $articles])
    @include('components.shine-newsletter')
@endsection