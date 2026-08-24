@extends('layouts.shine')

@section('shine-content')
    @include('components.shine-hero')
    @include('components.shine-programs', ['programs' => $programs ?? []])
    @include('components.shine-why')
    @include('components.shine-featured', ['featuredStartup' => $featuredStartup ?? null])
    @include('components.shine-cta')
@endsection
