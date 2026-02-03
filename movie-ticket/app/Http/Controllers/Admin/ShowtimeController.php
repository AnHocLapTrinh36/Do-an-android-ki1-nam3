<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Showtime;
use Illuminate\Http\Request;

class ShowtimeController extends Controller
{
    //
    public function index()
    {
        $showtimes=Showtime::with(['movie','cinema'])->get();
        return view('admin.showtimes.index',compact('showtimes'));
    }
    public function create()
    {
        $movies=Movie::all();
        $cinemas=Cinema::all();
        return view('admin.showtimes.create',compact('movies','cinemas'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'movie_id'=>'required|exists:movies,id',
            'cinema_id'=>'required|exists:cinemas,id',
            'room'=>'required|string',
            'start_time'=>'required|date',
            'price'=>'required|numeric',
        ]);
        Showtime::create($request->all());
        return redirect()->route('admin.showtimes.index')->with('success','them thanh cong');
    }
    public function edit(Showtime $showtime)
    {
        $movies=Movie::all();
        $cinemas=Cinema::all();
        // var_dump($showtime->id);
        // exit;
        return view('admin.showtimes.create',compact('showtime','movies','cinemas'));
    }
    public function update(Request $request,Showtime $showtime)
    {   
        $request->validate([
            'movie_id'=>'required|exists:movies,id',
            'cinema_id'=>'required|exists:cinemas,id',
            'room'=>'required|string',
            'start_time'=>'required|date',
            'price'=>'required|numeric',
        ]);
        $showtime->update($request->all());
        return redirect()->route('admin.showtimes.index')->with('success','cap nhat thanh cong');
    }
    public function destroy(Showtime $showtime)
    {
        $showtime->delete();
        return redirect()->route('admin.showtimes.index')->with('success','da xoa ');
    }
}
