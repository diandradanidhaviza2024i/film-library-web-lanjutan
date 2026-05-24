@extends('layouts.main')

@section('content')
<!-- Filter & Search Section -->
<form action="{{ route('home') }}" method="GET" class="mb-5">
    <div class="row align-items-center bg-dark p-3 rounded" style="border: 1px solid #333;">
        <div class="col-md-4 mb-2 mb-md-0">
            <h5 class="mb-0 text-muted">🔍 FILTERS</h5>
        </div>
        <div class="col-md-8">
            <div class="row g-2">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control bg-dark text-white border-secondary" placeholder="Search movies..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="genre" class="form-select bg-dark text-white border-secondary">
                        <option value="">All Genres</option>
                        @foreach($genres as $g)
                            <option value="{{ $g->id }}" {{ request('genre') == $g->id ? 'selected' : '' }}>{{ $g->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="year" class="form-select bg-dark text-white border-secondary">
                        <option value="">All Years</option>
                        @foreach($years as $y)
                            <option value="{{ $y->release_year }}" {{ request('year') == $y->release_year ? 'selected' : '' }}>{{ $y->release_year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-warning w-100">Apply</button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Tampilan Hasil / Katalog -->
<div class="row g-4">
    @forelse($films as $film)
        <div class="col-md-3 col-sm-6">
            <a href="{{ route('film.show', $film->slug) }}" class="text-decoration-none">
                <div class="card card-film h-100">
                    @if($film->poster_path)
                        <img src="{{ asset('storage/' . $film->poster_path) }}" class="card-img-top" alt="{{ $film->title }}" style="height: 350px; object-fit: cover;">
                    @else
                        <div class="card-img-top poster-placeholder" style="height: 350px;">No Poster Available</div>
                    @endif
                    <div class="card-body">
                        <h6 class="card-title text-white mb-1">{{ $film->title }} ({{ $film->release_year }})</h6>
                        <span class="badge bg-secondary">{{ $film->genre->name }}</span>
                        <span class="text-warning float-end">⭐ {{ $film->rating }}</span>
                    </div>
                </div>
            </a>
        </div>
    @empty
        <!-- Sesuai gambar referensi: Empty State -->
        <div class="col-12 text-center py-5" style="background-color: #1a1a1a; border-radius: 10px; border: 1px solid #333;">
            <h3 class="text-secondary mt-4">NO FILMS FOUND</h3>
            <p class="text-muted">Try adjusting your search or filters.</p>
        </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="mt-5 d-flex justify-content-center">
    {{ $films->links('pagination::bootstrap-5') }}
</div>
@endsection