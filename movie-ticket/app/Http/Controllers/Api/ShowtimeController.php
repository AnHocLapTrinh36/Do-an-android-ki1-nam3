<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Showtime;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShowtimeController extends Controller
{
    //
    public function index(){
        $showtimes=Showtime::with(['movie','cinema'])->get();
        return response()->json($showtimes);
    }
    public function show($id)
    {
        $showtime=Showtime::with(['movie','cinema'])->findOrFail($id);
        return response()->json($showtime);
    }
    public function showtimeByCinema($cinema_id)
    {
        $showtimes=DB::select("
        select s.*,m.title,m.poster
        from showtimes as s
        join movies as m on s.movie_id = m.id
        where s.cinema_id=?
        ",[$cinema_id]);
        return response()->json($showtimes);
    }
}
