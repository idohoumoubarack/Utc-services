@extends('layouts.academy')

@section('academy-content')
    @include('components.mentors-hero')
    @include('components.mentors-why')
    @include('components.mentors-grid', ['mentors' => $mentors, 'specialties' => $specialties])
    @include('components.mentor-featured', ['mentor' => $featuredMentor])
    @include('components.mentors-recruit')
    @include('components.mentors-cta')
@endsection
