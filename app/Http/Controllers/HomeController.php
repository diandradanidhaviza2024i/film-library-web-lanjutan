<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Film;
use App\Models\Genre;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Film::with('genre')->latest();

        // Fitur Pencarian (Search)
        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Fitur Filter Genre
        if ($request->has('genre') && $request->genre != '') {
            $query->where('genre_id', $request->genre);
        }

        // Fitur Filter Tahun
        if ($request->has('year') && $request->year != '') {
            $query->where('release_year', $request->year);
        }

        // Pagination 12 item per halaman
        $films = $query->paginate(12)->withQueryString();
        $genres = Genre::all();
        $years = Film::select('release_year')->distinct()->orderBy('release_year', 'desc')->get();

        return view('home', compact('films', 'genres', 'years'));
    }

    public function show($slug)
    {
        $film = Film::with('genre')->where('slug', $slug)->firstOrFail();
        return view('films.show', compact('film'));
    }
}

