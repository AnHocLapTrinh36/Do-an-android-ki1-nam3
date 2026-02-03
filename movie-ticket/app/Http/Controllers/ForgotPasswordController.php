<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Mail;
use App\Mail\OTPMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{
    // gửi otp
    public function sendOTP(Request $request)
    {
        $request->validate(['email'=>'required|email']);
        $user=User::where('email',$request->email)->first();
        if(!$user){
            return response()->json(['message'=>'Email không tồn tại'],400);
        }
        $otp=rand(100000,999999);
        $user->reset_token=$otp;
        $user->reset_token_expires_at=now()->addMinute(10);
        $user->save();
        Mail::to($user->email)->send(new OTPMail($otp));
        return response()->json(['message','OTP đã được gửi đến mail của bạn']);
    }
    // xác thực OTP và đổi mật khẩu
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'=>'required|email',
            'otp'=>'required',
            'password'=>'required|min:6',
        ]);
        $user=User::where('email',$request->email)->first();
        if(!$user)
        {
            return response()->json(['message'=>'Email không tồn tại'],404);
        }
        if($user->reset_token !==$request->otp){
            return response()->json(['message'=>'OTP không đúng'],400);
        }
        if($user->reset_token_expires_at<now())
        {
            return response()->json(['message'=>'OTP đã hết hạn'],400);
        }
        $user->password=Hash::make($request->password);
        $user->reset_token=null;
        $user->reset_token_expires_at=null;
        $user->save();
        return response()->json(['message'=>'Đổi mật khẩu thành công']);
    }
}
