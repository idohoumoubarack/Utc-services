@extends('layouts.app')

@section('content')
    {{-- Navbar spécifique à l'Academy (remplace la navbar principale) --}}
    @include('components.academy-main-navbar')

    {{-- Contenu des pages Academy --}}
    <main class="min-h-screen">
        @yield('academy-content')
    </main>

    {{-- ✅ AJOUT DU FOOTER SPÉCIFIQUE À L'ACADEMY --}}
    @include('components.academy-footer')
@endsection
