<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Seat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    //
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'showtime_id' => 'required|exists:showtimes,id',
            'seat_id' => 'required|exists:seats,id',
        ]);
        $seat = Seat::find($request->seat_id);
        if ($seat->is_booked)
            return response()->json(['message' => 'ghe da duoc dat'], 400);
        $booking = Booking::create([
            'user_id' => $request->user_id,
            'showtime_id' => $request->showtime_id,
            'seat_id' => $request->seat_id,
            'booking_time' => now(),
        ]);
        //cap nhat ghe duoc dat

        Seat::where('id', $request->seat_id)->update(['is_booked' => 1]);
        return response()->json([
            'message' => 'dat ve thanh cong',
            'booking' => $booking,
        ], 201);
    }
    //lay danh sach cho booking cua 1 user(dung cho man hinh 'Lich su dat ve')
    public function index($userId)
    {
        $bookings = Booking::with(['showtime.movie', 'showtime.cinema', 'seat'])
            ->where('user_id', $userId)
            ->get();
        return response()->json($bookings);
    }
    //xem chi tiet mot booking
    public function show($id)
    {
        $booking = Booking::with(['showtime.moive', 'showtime.cinema', 'seat', 'user'])
            ->findOrFail($id);
        return response()->json($booking);
    }
    public function getAllBookings($id)
    {
        $bookings = DB::select("select 
                                b.*,
                                p.status as payment_status,
                                m.title as movie_title,
                                s.seat_number as seat_number,
                                st.start_time as showtime_time
                                from bookings as b 
                                left join payments as p on b.id =p.booking_id
                                join seats as s on b.seat_id = s.id 
                                join showtimes as st on b.showtime_id=st.id
                                join movies as m on st.movie_id = m.id
                                where user_id =?", [$id]);
        return response()->json($bookings);
    }
}
