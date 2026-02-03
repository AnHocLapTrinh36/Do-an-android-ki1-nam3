@extends('layouts.app')
@section('content')
@if(session('error'))
<div class="alert alert-danger">
    {{session('error')}}
</div>
@endif
<div class="container">
    <h1>{{isset($booking)?'Sửa vé':'Thêm vé'}}</h1>
    <form action="{{isset($booking)?route('admin.bookings.update',$booking->id) : route('admin.bookings.store')}}" method="POST">
        @csrf
        @if(isset($booking))
        @method('PUT')
        @endif
        <div class="mb-3">
            <label for="">Suất chiếu</label>
            <select name="showtime_id" id="" class="form-control" required>
                <option value="">--Chọn suất chiếu--</option>
                @foreach($showtimes as $showtime)
                <option value="{{$showtime->id}}" {{(isset($booking)&& $booking->showtime_id==$showtime->id)?'selected':''}}>
                    {{$showtime->start_time}}
                </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="">Nhập id khách hàng</label>
            <input type="number" name="user_id" class="form-control" value="{{old('user_id',$booking->user_id??'')}}" required>
        </div>
        <div class="mb-3">
            <label for="">chọn ghế</label>
            <select name="seat_id" id="" class="form-control" required>
                <option value="">--Chọn ghế ngồi--</option>
                @foreach($seats as $seat)
                <option value="{{$seat->id}}" {{(isset($booking)&& $booking->seat_id==$seat->id)?'selected':''}}>
                    {{$seat->seat_number}}
                </option>
                @endforeach
            </select>
        </div>
        
        <button type="submit">Lưu</button>
    </form>
</div>
@endsection