@extends('layouts.app')
@section('content')
<div class="container">
    <h1>{{isset($showtime)?'Sửa suất chiếu':'Thêm suất chiếu'}}</h1>
    <form action="{{isset($showtime)?route('admin.showtimes.update',$showtime->id):route('admin.showtimes.store')}}" method="POST">
        @csrf 
        @if(isset($showtime))
            @method('PUT')
        @endif
        <div class="mb-3">
            <label for="">Phim</label>
            <select name="movie_id" id=""class="form-control"required>
                <option value="">--Chọn phim--</option>
                @foreach($movies as $movie)
                    <option value="{{$movie->id}}"{{(isset($showtime)&& $showtime->movie_id==$movie->id)?'selected':''}}>
                        {{$movie->title}}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="">Rạp</label>
            <select name="cinema_id" id=""class="form-control"required>
                <option value="">--Chọn Rạp--</option>
                @foreach($cinemas as $cinema)
                    <option value="{{$cinema->id}}"{{(isset($showtime)&& $showtime->cinema_id==$cinema->id)?'selected':''}}>
                        {{$cinema->name}}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="">Phòng</label>
            <input type="text"name="room"class="form-control"value="{{old('room',$showtime->room??'')}}"required>
        </div>
        <div class="mb-3">
            <label for="">Thời gian bắt đầu</label>
            <input type="datetime-local"name="start_time"class="form-control"
            value="{{old('start_time',isset($showtime)?date('Y-m-d\TH:i',strtotime($showtime->start_time)):'')}}"required>
        </div>
        <div class="mb-3">
            <label for="">Giá vé</label>
            <input type="number" step="0.1"name="price"class="form-control" value="{{old('price',$showtime->price??'')}}"required>
        </div>
        <button type="submit">Lưu</button>
    </form>
</div>
@endsection