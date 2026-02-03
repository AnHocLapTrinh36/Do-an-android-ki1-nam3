<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Support\Facades\DB; 
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
  public function store(Request $request)
  {
    $request->validate([
      'booking_id'=>'required|exists:bookings,id',
      'amount'=>'required|numeric',
      'method'=>'required|string',
    ]);
    $payment=DB::select("select * from payments where booking_id =? and amount=? and method=?",[$request->booking_id,$request->amount,$request->method]);
    if(!empty($payment))
    {
        return response()->json(['message'=>'Bạn đã thanh toán trước đó'],200);
    }
    $payment=Payment::create([
      'booking_id'=>$request->booking_id,
      'amount'=>$request->amount,
      'method'=>$request->method,
      'status'=>'paid',
    ]);
    return response()->json(['message'=>'thanh toan thanh cong','payment'=>$payment],201);
  }
}
