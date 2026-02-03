<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    //
    public function index() {
        $bookings=Booking::doesntHave('payment')->get();
        return view('admin.payments.index',compact('bookings'));
    }
    public function create($bookingId=null)
    {
        $bookings=Booking::doesntHave('payment')->get();
        $selectedBooking=null;
        if( $bookingId)
        {
            $selectedBooking=Booking::find($bookingId);
        }
        return view('admin.payments.create',compact('bookings','selectedBooking'));
    }
    public function store(Request $request)
    {
        $data=$request->validate([
            'booking_id'=>'required:exists:bookings,id',
            'amount'=>'required|numeric:min:0',
            'payment_method'=>'required|string|in:cash,momo',
        ]);
        //SELECT * FROM bookings
        // LEFT JOIN showtimes ON showtimes.id = bookings.showtime_id
        // WHERE bookings.id = [booking_id]
        // LIMIT 1;
        $booking=Booking::with('showtime')->findOrFail($data['booking_id']);
        //lấy giá vé
        $ticketPrice=$booking->showtime->price??0;
        if($data['amount']!=$ticketPrice)
        {
            return back()->with('error','số tiền phải bằng giá suất chiếu');
        }
        $data['status']='paid';
        Payment::create($data);
        return redirect()->route('admin.payments.create')->with('success','Thanh toán thành công');
    }
    // public function destroy($id)
    // {
    //     $payment=Payment::findOrFail($id);
    //     $payment->delete();
    //     return redirect()->route('admin.payments.index')->with('success','da xoa thanh cong');
    // }
}
