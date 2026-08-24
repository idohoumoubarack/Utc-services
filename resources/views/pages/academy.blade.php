@extends('layouts.academy') {{-- Changement ici --}}

@section('academy-content') {{-- Changement ici --}}
    @include('components.academy-hero')
    @include('components.academy-stats')
    @include('components.academy-programs')
    @include('components.academy-pedagogy')
    @include('components.academy-cta')
@endsection
