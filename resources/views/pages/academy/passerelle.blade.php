@extends('layouts.academy')

@section('academy-content')
    @include('components.passerelle-hero')
    @include('components.passerelle-programs', ['programs' => $programs])
    @include('components.passerelle-safety', ['safetyPoints' => $safetyPoints])
    @include('components.passerelle-testimonials', ['testimonials' => $testimonials])
    @include('components.passerelle-faq', ['faqs' => $faqs])
    @include('components.passerelle-cta')
@endsection
