@extends('layouts.academy')

@section('academy-content')
    {{-- Hero --}}
    @include('components.success-hero')

    {{-- Sélecteur d'année (Sticky) --}}
    @include('components.success-year-tabs', ['years' => $years, 'defaultYear' => $defaultYear])

    {{-- Contenu dynamique par année --}}
    <div x-data="{ activeYear: '{{ $defaultYear }}' }">
        @foreach($promotions as $year => $data)
            {{-- Spotlight Major Suprême --}}
            @include('components.success-spotlight', ['promotion' => ['year' => $year, 'data' => $data]])

            {{-- Podium Top 3 --}}
            @include('components.success-podium', ['promotion' => ['year' => $year, 'data' => $data]])
        @endforeach
    </div>

    {{-- CTA Final --}}
    @include('components.success-cta')
@endsection
