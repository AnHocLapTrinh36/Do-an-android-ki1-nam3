@extends('layouts.app')
@section('content')
<div class="container">
    <a href="{{route('admin.payments.create')}}"class="btn btn-success mb-3">Thanh toán tại quầy</a>
    <h2 class="mb-4">Danh sách đặt vé chưa thanh toán</h2>
    @if($bookings->isEmpty())
        <div class="alert alert-info">
            Không có đơn đặt vé nào chờ thanh toán
        </div>
    @else 

    <table class="table table-bordered table-hover">
        <thead class="">
            <tr>
                <th>Tên khách hàng </th>
                <th>Tên phim</th>
                <th>Suất chiếu</th>
                <th>Ghế</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
                <tr>
                    <td>{{$booking->user->name??'Không rõ'}}</td>
                    <td>{{$booking->showtime->movie->title??''}}</td>
                    <td>
                        {{\Carbon\Carbon::parse($booking->showtime->start_time)->format('d/m/Y H:i')}}
                    </td>
                    <td>{{$booking->seat->seat_number??''}}</td>
                    <td>
                        <a href="{{route('admin.payments.create',$booking->id)}}">
                            <button class="btn btn-sm btn-info">Thanh toán trực tiếp</button>
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
