@extends('layouts.app')

@section('content')
    @include('components.shine-navbar')
    <main>
        @yield('shine-content')
    </main>
@endsection