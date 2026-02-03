<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redis;

class AuthController extends Controller
{
    //dang ki nguoi dung moi 
    public function register(Request $request)
    {
        // dd($request);
        $request->validate([
            'name' => 'required|string',
            'phone' => 'required|numeric|digits:10|unique:users,phone', //digtis:10 là ràng buộc chỉ được nhập 10 số
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:6',
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);
        return response()->json([
            'success' => true,
            'message' => 'dang ki thanh cong',
            'data' => $user,
        ]);
    }
    public function update(Request $request)
    {
        $request->validate([
            // 'newEmail'=>'required|string|email|unique:users,email    ',
            // 'email' => 'required|string|email',
            // 'password' => 'required|string|min:6',
            'newName' => 'required|string',
            'newPhone' => 'required|numeric|digits:10|unique:users,phone', //digtis:10 là ràng buộc chỉ được nhập 10 số
            // 'newPassword' => 'required|string',
        ]);
        $user = User::where('id', $request->userId)->first();
        // if (!$user) {
        //     return response()->json([
        //         'status' => false,
        //         'message' => 'tai khoan khong ton tai'
        //     ], 404);
        // }
        // if (!Hash::check($request->password, $user->password))
        //     return response()->json([
        //         'status' => false,
        //         'message' => 'sai tai khoan hoac mat khau'
        //     ]);
        $user->name = $request->newName;
        // $user->password = Hash::make($request->newPassword);
        $user->phone = $request->newPhone;

        // $user->email = $request->newEmail;
        $user->save();
        return response()->json([
            'success' => true,
            'message' => 'cap nhat  thanh cong',
            'data' => $user,
        ]);
    }
    //đăng nhập 
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);
        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'email hoac mat khau khong dung '
            ], 401);
        }
        return response()->json([
            'success' => true,
            'message' => 'Đăng nhập thành công ',
            'data' => $user
        ]);
    }
    //upload avatar
    public function uploadAvatar(Request $request)
    {
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            //cập nhật db
            $user = User::findOrFail($request->user_id);
            $user->avatar = $path;
            $user->save();
            //trả về kết quả cho client
            return response()->json(['avatar_url' => asset('storage/' . $path)]);
        } else {
            return response()->json(['error' => 'khong có ảnh gửi lên'], 400);
        }
    }
    //lấy thông tin tài khoản theo id
    public function getUserById(Request $request)
    {
        try{
            $user=User::find($request->id);
            if(!$user)
            {
                return response()->json([
                    'error'=>"không tìm thấy user"
                ],404);
            }
            return response()->json($user);
        }catch(\Exception $e){
            return response()->json(['error'=>"lỗi khi lấy user theo id"],500);
        }
    }
    public function changePassword(Request $request)
    {
        $request->validate([
        
            'password' => 'required|string|min:6',
           'newPassword' => 'required|string',
        ]);
        $user = User::where('id', $request->userId)->first();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'tai khoan khong ton tai'
            ], 404);
        }
        if (!Hash::check($request->password, $user->password))
            return response()->json([
                'status' => false,
                'message' => 'sai mat khau'
            ]);
     
        $user->password = Hash::make($request->newPassword);
     
        $user->save();
        return response()->json([
            'success' => true,
            'message' => 'đổi mật khẩu thanh cong',
            'data' => $user,
        ]);
    }
}
