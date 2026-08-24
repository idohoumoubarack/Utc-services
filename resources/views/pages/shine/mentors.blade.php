@extends('layouts.shine')

@section('shine-content')
    @include('components.shine-mentors-hero')
    @include('components.shine-mentors-stats', ['stats' => $stats ?? []])
    @include('components.shine-mentors-grid', ['categories' => $categories, 'mentors' => $mentors])
    @include('components.shine-mentors-recruit')
    @include('components.shine-mentors-cta')
@endsection
