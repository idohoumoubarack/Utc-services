@extends('layouts.app')

@section('content')
    @include('components.business-hero')
    @include('components.business-metrics', ['metrics' => $metrics])
    @include('components.business-why')
    @include('components.business-solutions', ['solutions' => $solutions])
    @include('components.business-methodology', ['methodology' => $methodology])
    @include('components.business-partners', ['partners' => $partners])
    @include('components.business-case-study', ['caseStudy' => $caseStudy])
    @include('components.business-audit-form')
    @include('components.business-cta')
@endsection