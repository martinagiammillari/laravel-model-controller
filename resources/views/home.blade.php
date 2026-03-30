{{-- Diciamo a Blade di usare il layout creato sopra --}}
@extends('layouts.app')

{{-- Definiamo il titolo della pagina --}}
@section('title', 'Home - Lista Film')

{{-- Inseriamo il contenuto dentro la sezione 'content' --}}
@section('content')
<div class="container">
    <div class="row g-4">
        @forelse ($movies as $movie)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                {{-- Usiamo il componente card --}}
                <x-movie-card :movie="$movie" />
            </div>
        @empty
            <div class="col-12 text-center">
                <p class="alert alert-warning">Nessun film trovato nel database.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection