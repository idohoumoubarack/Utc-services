@extends('layouts.academy')

@section('academy-content')
    @include('components.album-masonry', ['album' => $albumData, 'media' => $media])
    @include('components.gallery-lightbox', ['media' => $media])
    @include('components.gallery-cta')
@endsection
