@extends('layouts.academy')

@section('academy-content')
    @include('components.course-hero', ['course' => $course])
    @include('components.course-nav')
    @include('components.course-outcomes', ['outcomes' => $outcomes])
    @include('components.course-syllabus', ['syllabus' => $syllabus])
    @include('components.course-mentor', ['mentor' => $mentor])
    @include('components.course-testimonials', ['testimonials' => $testimonials])
    @include('components.course-faq', ['faq' => $faq])
    @include('components.course-cta', ['course' => $course])
@endsection
