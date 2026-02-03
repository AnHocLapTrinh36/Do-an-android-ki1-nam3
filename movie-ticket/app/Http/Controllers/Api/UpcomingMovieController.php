<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UpcomingMovie;
use Illuminate\Http\Request;

class UpcomingMovieController extends Controller
{
    //
    public function index()
    {
        $upcomingMovies=UpcomingMovie::all();
        return response()->json($upcomingMovies);
    }
    public function show($id)
    {
        $upcomingMovie=UpcomingMovie::findOrFail($id);
        return response()->json($upcomingMovie);
    }
}
