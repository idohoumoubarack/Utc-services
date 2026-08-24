@extends('layouts.shine')

@section('shine-content')
    @include('components.shine-programs-hero')
    @include('components.shine-programs-timeline')

    @foreach($programs as $index => $program)
        @include('components.shine-program-detail', ['program' => $program, 'index' => $index])
    @endforeach

    @include('components.shine-programs-comparison')
    @include('components.shine-programs-cta')
@endsection
