@extends('layouts.app')
@section('content')
<div class="container">
    <h2 class="mb-4">Danh sách đặt vé</h2>
     <a href="{{route('admin.bookings.create')}}"class="btn btn-success mb-3">Đặt hộ vé</a>
    <table class="table table-bordered table-hover">
        <thead class="">
            <tr>
                <th>ID</th>
                <th>Khách hàng</th>
                <th>Phim</th>
                <th>Suất chiếu</th>
                <th>Ghế</th>
                <th>Thời gian đặt</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
                <tr>
                   <td>{{$booking->id}}</td> 
                   <td>{{$booking->user->name??''}}</td> 
                   <td>{{$booking->showtime->movie->title??''}}</td> 
                   <td>{{$booking->showtime->start_time??''}}</td> 
                   <td>{{$booking->seat->seat_number??''}}</td> 
                   <td>{{$booking->booking_time??''}}</td> 
                   <td>
                    <!-- <a href="{{route('admin.bookings.show',$booking->id)}}" class="btn btn-sm btn-info">Xem</a> -->
                    <form action="{{route('admin.bookings.destroy',$booking->id)}}"method="POST" style="display:inline-block;" onsubmit="return confirm('Bạn có chắc muốn xóa')">
                        @csrf 
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Xóa</button>
                    </form>
                </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
