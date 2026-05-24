@extends('layouts.main')

@section('content')
<div class="row mt-4">
    <div class="col-md-4">
        @if($film->poster_path)
            <img src="{{ asset('storage/' . $film->poster_path) }}" class="img-fluid rounded shadow-lg" alt="{{ $film->title }}">
        @else
            <div class="img-fluid rounded shadow-lg poster-placeholder" style="height: 500px; width: 100%;">No Poster Available</div>
        @endif
    </div>
    <div class="col-md-8">
        <h1 class="text-warning">{{ $film->title }}</h1>
        <div class="d-flex gap-3 mb-3">
            <span class="badge bg-secondary fs-6">{{ $film->genre->name }}</span>
            <span class="text-muted fs-6">📅 {{ $film->release_year }}</span>
            <span class="text-warning fs-6">⭐ {{ $film->rating }} / 10</span>
        </div>
        
        <div class="mb-4">
            <h5 class="text-light">Pemeran (Cast)</h5>
            <p class="text-secondary">{{ $film->cast ?? 'Tidak ada informasi pemeran.' }}</p>
        </div>

        <h4>Sinopsis</h4>
        <p class="text-light" style="line-height: 1.8;">
            {{ $film->description }}
        </p>
        <a href="/" class="btn btn-outline-light mt-3">⬅ Back to Catalog</a>
    </div>
</div>
@endsection