<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seat;
use App\Models\Showtime;
use Illuminate\Http\Request;

class SeatController extends Controller
{
    //
    public function index()
    {
        $seats = Seat::with(['showtime'])->get();
            // dd($seats);

        return view('admin.seats.index', compact('seats'));
    }
    public function create()
    {
        $showtimes = Showtime::all();
        return view('admin.seats.create', compact('showtimes'));
    }
    public function store(Request $request)
    {
    
 
        $request->validate([
            'showtime_id' => 'required|exists:showtimes,id',
            'row' => 'required|string',
            'column' => 'required|integer',
            'is_booked' => 'nullable|integer',
        ]);
        $exists=Seat::where('showtime_id',$request->showtime_id)
        ->where('row',$request->row)
        ->where('column',$request->column)
        ->exists();
        if($exists)
        {
            return back()->with('error','ghe nay da ton tai trong suat chieu');
        }
        Seat::create([
            'showtime_id' => $request->showtime_id,
            'seat_number' =>  $request->row.$request->column,
            'row' => $request->row,
            'column' => $request->column,
            'is_booked' => $request->is_booked,
        ]);
        return redirect()->route('admin.seats.index')->with('success', 'them thanh cong');
    }
    public function edit(Seat $seat)
    {
        $showtimes = Showtime::all();
        return view('admin.seats.create', compact('seat', 'showtimes'));
    }
    public function update(Request $request, Seat $seat)
    {   $request->validate([
            'showtime_id' => 'required|exists:showtimes,id',
            'row' => 'required|string',
            'column' => 'required|integer',
            'is_booked' => 'nullable|integer',
        ]);
          $exists=Seat::where('showtime_id',$request->showtime_id)
        ->where('row',$request->row)
        ->where('id','!=',$seat->id)
        ->where('column',$request->column)
        ->exists();
         if($exists)
        {
            return back()->with('error','ghe nay da ton tai trong suat chieu');
        }
        $seat->update([
            'showtime_id' => $request->showtime_id,
            'seat_number' =>  $request->row.$request->column,
            'row' => $request->row,
            'column' => $request->column,
            'is_booked' => $request->is_booked,
        ]);
        return redirect()->route('admin.seats.index')->with('success', 'cap nhat thanh cong');
    }
    public function destroy(Seat $seat)
    {
        $seat->delete();
        return redirect()->route('admin.seats.index')->with('success', 'xoa thanh cong');
    }
}
