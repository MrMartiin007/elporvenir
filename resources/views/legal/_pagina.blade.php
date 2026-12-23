{{-- Estructura común de las páginas legales --}}
@extends('layouts.shop')

@section('seo')
    <x-seo-meta :title="$titulo . ' | El Porvenir Beauty Center'" :description="$resumen"
        keywords="El Porvenir, Puerto Barrios, políticas" :image="asset('logo.jpg')" :url="$url" type="website" />
@endsection

@section('content')
    <style>
        .legal { max-width: 820px; }
        .legal h1 { font-family: 'Playfair Display', serif; font-size: 1.9rem; }
        .legal h2 { font-family: 'Playfair Display', serif; font-size: 1.2rem; margin-top: 1.75rem; }
        .legal p, .legal li { line-height: 1.7; }
    </style>
    <div class="container legal py-4 mb-4">
        <h1>{{ $titulo }}</h1>
        <p class="text-muted small">El Porvenir Beauty Center · Puerto Barrios, Izabal, Guatemala</p>

        @yield('texto')

        <h2>¿Dudas?</h2>
        <p>Escríbenos por <a href="https://wa.me/50238995635" target="_blank" rel="noopener">WhatsApp al 3899-5635</a>
            o visita la página de <a href="{{ route('contact') }}">contacto</a>.</p>
    </div>
@endsection
