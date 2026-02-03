@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Danh sách suất chiếu</h1>
    <a href="{{route('admin.showtimes.create')}}"class="btn btn-success mb-3">Thêm suất chiếu</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Phim</th>
                <th>Rạp</th>
                <th>Phòng</th>
                <th>Thời gian bắt đầu</th>
                <th>Giá vé</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @foreach($showtimes as $showtime)
            <tr>
                <td>{{$showtime->id}}</td>
                <td>{{$showtime->movie->title??''}}</td>
                <td>{{$showtime->cinema->name??''}}</td>
                <td>{{$showtime->room}}</td>
                <td>{{$showtime->start_time}}</td>
                <td>{{number_format($showtime->price,0,',','.')}}đ</td>
                <td>
                    <a href="{{route('admin.showtimes.edit',$showtime->id)}}"class="btn btn-info btn-sm">Sửa</a>
                    <form action="{{route('admin.showtimes.destroy',$showtime->id)}}"method="POST" style="display:inline-block">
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