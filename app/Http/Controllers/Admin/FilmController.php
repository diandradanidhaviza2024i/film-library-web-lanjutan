<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class FilmController extends Controller
{
    public function index()
    {
        $films = Film::with('genre')->latest()->paginate(10);
        return view('admin.films.index', compact('films'));
    }

    public function create()
    {
        $genres = Genre::all();
        return view('admin.films.create', compact('genres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'cast' => 'required|string',
            'release_year' => 'required|digits:4',
            'rating' => 'required|numeric|min:0|max:10',
            'genre_id' => 'required|exists:genres,id',
            'poster' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload Gambar
        $posterPath = $request->file('poster')->store('posters', 'public');

        Film::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(),
            'description' => $request->description,
            'cast' => $request->cast,
            'release_year' => $request->release_year,
            'rating' => $request->rating,
            'genre_id' => $request->genre_id,
            'poster_path' => $posterPath,
        ]);

        return redirect()->route('admin.films.index')->with('success', 'Film berhasil ditambahkan!');
    }

    // Edit, Update, Destroy bisa Anda tambahkan dengan pola yang sama.
    // Untuk Destroy pastikan menghapus gambar dengan Storage::disk('public')->delete($film->poster_path);
}
