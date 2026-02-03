@extends('layouts.app')
@section('content')
@if(session('error'))
<div class="alert alert-danger">
    {{session('error')}}
</div>
@endif
<div class="container">
    <h1>Thanh toán tại quầy</h1>
    <form action="{{route('admin.payments.store')}}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="">Chọn vé cần thanh toán</label>
            <select name="booking_id" id="" class="form-select" required>
                <option value="">--Chọn vé--</option>
                @foreach($bookings as $booking)
                <option value="{{$booking->id}}"
                @if(isset($selectedBooking )&& $selectedBooking->id==$booking->id)
                selected 
                @endif
                >
                    Vé #{{$booking->id}} - Người dùng: {{$booking->user->name ?? 'Không rõ'}}
                </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="">Số tiền</label>
            <input type="number" name="amount" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="">Phương thức thanh toán</label>
            <select name="payment_method" id="" class="form-select" required>
                <option value="">--Chọn phương thức--</option>
                <option value="cash">Tiền mặt</option>
                <option value="momo">Momo</option>
            </select>
        </div>

        <button type="submit">Xác nhận thanh toán</button>
    </form>
</div>
@endsection