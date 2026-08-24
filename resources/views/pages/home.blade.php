
@extends('layouts.app')

@section('content')
    @include('components.hero')
    @include('components.about')
    @include('components.services', ['homeServices' => $homeServices ?? []])
    @include('components.approach')
    @include('components.why-us')
    @include('components.testimonials')
    @include('components.partners')
    
@endsection
