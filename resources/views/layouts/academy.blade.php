@extends('layouts.app')

@section('content')
    {{-- Navbar spécifique à l'Academy (remplace la navbar principale) --}}
    @include('components.academy-main-navbar')

    {{-- Contenu des pages Academy --}}
    <main>
        @yield('academy-content')
    </main>
@endsection
