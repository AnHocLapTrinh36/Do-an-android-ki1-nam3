@extends('layouts.app')
@section('content')
@if(session('error'))
    <div class="alert alert-danger">
        {{session('error')}}
    </div>
@endif 
<div class="container">
    <h1>{{isset($user)?'Sửa người dùng':'Thêm người dùng'}}</h1>
    <form action="{{isset($user)?route('admin.users.update',$user->id):route('admin.users.store')}}" method="POST">
        @csrf
        @if(isset($user))
        @method('PUT')
        @endif
        <div class="mb-3">
            <label for="">Tên tài khoản</label>
            <input type="text" name="name" class="form-control" value="{{old('name',$user->name??'')}}" required>
        </div>
        <div class="mb-3">
            <label for="">Email</label>
            <input type="email" name="email" class="form-control" value="{{old('email',$user->email??'')}}" required>
        </div>
        <div class="mb-3">
            <label for="">Phone</label>
            <input type="number" name="phone" class="form-control" value="{{old('phone',$user->phone??'')}}" required>
        </div>
        <div class="mb-3">
            <label for="">Mật khẩu</label>
            <input type="password" name="password" class="form-control" value="{{old('password',$user->password??'')}}" required>
        </div>
        <div class="mb-3">
            <label for="">Vai trò</label>
            <select name="role" id="" class="form-control" required>
                <option value="user" {{old('role',$user->role??'user')=='user'?'selected':''}}>Người dùng</option>
                <option value="admin" {{old('role',$user->role??'admin')=='admin'?'selected':''}}>Người quản trị</option>
            </select>
        </div>

        <button type="submit">Lưu</button>
    </form>
</div>
@endsection