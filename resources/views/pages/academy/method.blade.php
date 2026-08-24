@extends('layouts.academy')

@section('academy-content')
    @include('components.method-hero')
    @include('components.method-pillars', ['pillars' => $pillars])
    @include('components.method-timeline', ['timeline' => $timeline])
    @include('components.method-mentorship')
    @include('components.method-comparison', ['comparison' => $comparison])
    @include('components.method-cta')
@endsection
