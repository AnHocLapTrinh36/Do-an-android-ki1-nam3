<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Seat;
class SeatController extends Controller{
    public function getByShowtime($showtimeId)
    {
        $seats=Seat::where('showtime_id',$showtimeId)->get();
        return response()->json($seats);
    }
}