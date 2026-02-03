<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    //
    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }
    public function create()
    {
        return view('admin.users.create');
    }
    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string',
            'email' => 'required|string|email|unique:users,email',
            'password' => 'required|string',
            'phone' => 'required|numeric|digits:10|unique:users,phone', //digtis:10 là ràng buộc chỉ được nhập 10 số
            'role' => 'required|string|in:admin,user',
        ]);

        $exists = User::where('email', $request->email)
            ->exists();
        if ($exists) {
            return back()->with('error', 'email trung');
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'them thanh cong');
    }
    public function edit(User $user)
    {
        return view('admin.users.create', compact('user'));
    }
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|string|email|unique:users,email,'.$user->id,
            'phone' => 'required|numeric|digits:10|unique:users,phone,'.$user->id, //digtis:10 là ràng buộc chỉ được nhập 10 số
            'password' => 'required|string',
            'role' => 'required|string|in:admin,user',
        ]);
        $password = $request->password;
        if ($request->filled('password'))
            $password = Hash::make($request->password);
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => $password,
            'role' => $request->role,
        ]);
        return redirect()->route('admin.users.index')->with('success', 'cap nhat thanh cong');
    }
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'da xoa ');
    }
}
