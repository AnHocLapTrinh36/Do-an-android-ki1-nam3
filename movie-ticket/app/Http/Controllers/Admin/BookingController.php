<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Seat;
use App\Models\Showtime;
use App\Models\User;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    //
    public function index()
    {
        $bookings = Booking::with(['user', 'showtime', 'seat'])->get();
        return view('admin.bookings.index',compact('bookings'));
    }
    public function create()
    {
        $users=User::all();
        $showtimes=Showtime::all();
        $seats=Seat::where('is_booked',0)->get();//chỉ lấy ghế chưa được đặt
        return view('admin.bookings.create',compact('users','showtimes','seats'));
    }
    public function store(Request $request)
    {
  
        $data=$request->validate([
            'user_id'=>'required|exists:users,id',
            'showtime_id'=>'required|exists:showtimes,id',
            'seat_id'=>'required|exists:seats,id',
        ]);
//    dd($request->all());
        //kiem tra ghe da duoc dat hay chua( sẽ không bao giờ xảy ra vì, ta chỉ lấy những ghế chưa được đặt để hiển thị);
        $seat=Seat::findOrFail($request->seat_id);
        //kiem tra co ton tai khach hang tren khong(se khong bao giờ xảy ra vì validate đã giúp)
        $user=User::find($request->user_id);
        if(!$user)
        {
            return back()->with('error','khong ton tai nguoi dung nay');
        }
        if($seat->is_booked)
        {
            return back()->with('error','ghế này đã được đặt!');
        }
        Booking::create($data);
        $seat->update(['is_booked'=>1]);
        return redirect()->route('admin.bookings.index')->with('success','Đặt vé thành công');
    }
    public function edit($id)
    {
        $booking=Booking::findOrFail($id);
        $users=User::all();
        $showtimes=Showtime::all();
        $seats=Seat::all();
        return view('admin.bookings.edit',compact('booking','users','showtimes','seats'));
    }
    public function update(Request $request, $id)
    {
        $booking=Booking::findOrFail($id);
        $request->validate([
            'user_id'=>'required|exists:users,id',
            'showtime_id'=>'required|exists:showtimes,id',
            'seat_id'=>'required|exists:seats,id',
        ]);
        //kiem tra co ton tai khach hang tren khong
        if(!User::findOrFail($request->user_id))
        {
            return back()->with('error','khong ton tai nguoi dung nay');
        }
        if($booking->seat_id != $request->seat_id){
            $booking->seat->update(['is_booked'=>0]);
            $newSeat=Seat::findOrFail($request->seat_id);
            if($newSeat->is_booked)
            {
                return back()->with('error','Ghế mới đã được đặt');
            }
            $newSeat->update(['is_booked'=>1]);
        }
        $booking->update([
            'user_id'=>$request->user_id,
            'showtime_id'=>$request->showtime_id,
            'seat_id'=>$request->seat_id,
        ]);
        return redirect()->route('admin.bookings.index')->with('success','Cập nhật thành công');
    }
    public function show($id)
    {
        $booking=Booking::with(['user','showtime','seat'])->findOrFail($id);
        return view('admin.bookings.show',compact('booking'));
    }
    public function destroy($id)
    {
        $booking=Booking::findOrFail($id);
        if($booking->seat)
        {
            $booking->seat->update(['is_booked'=>0]);
        }$booking->delete();
        return redirect()->route('admin.bookings.index')->with('success','da xoa thanh cong');
    }
}
