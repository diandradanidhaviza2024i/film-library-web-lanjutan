<?php

use App\Models\Film;

Route::get('/films', function () {
    return response()->json([
        'success' => true,
        'message' => 'List Data Film',
        'data'    => Film::with('genre')->latest()->get()
    ], 200);
});

