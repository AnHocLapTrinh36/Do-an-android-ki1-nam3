@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Danh sách ghế</h1>
    <a href="{{route('admin.seats.create')}}"class="btn btn-success mb-3">Thêm ghế</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Suất chiếu</th>
                <th>Số ghế</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @foreach($seats as $seat)
            <tr>
                <td>{{$seat->id}}</td>
                <td>{{$seat->showtime->start_time??''}}</td>
                <td>{{$seat->seat_number}}</td>
                <td>{{$seat->is_booked == 1?'Đã được đặt':'trống'}}</td>
                <td>
                    <a href="{{route('admin.seats.edit',$seat->id)}}"class="btn btn-info btn-sm">Sửa</a>
                    <form action="{{route('admin.seats.destroy',$seat->id)}}"method="POST" style="display:inline-block">
                        @csrf 
                        @method('DELETE')
                        <button type="submit"class="btn btn-danger btn-sm">Xóa</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection