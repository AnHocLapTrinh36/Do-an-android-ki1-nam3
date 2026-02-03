@extends('layouts.app')
@section('content')
@if(session('error'))
<div class="alert alert-danger">
    {{session('error')}}
</div>
@endif
<div class="container">
    <h1>{{isset($seat)?'Sửa ghế':'Thêm ghế'}}</h1>
    <form action="{{isset($seat)?route('admin.seats.update',$seat->id) : route('admin.seats.store')}}" method="POST">
        @csrf
        @if(isset($seat))
        @method('PUT')
        @endif
        <div class="mb-3">
            <label for="">Suất chiếu</label>
            <select name="showtime_id" id="" class="form-control" required>
                <option value="">--Chọn suất chiếu--</option>
                @foreach($showtimes as $showtime)
                <option value="{{$showtime->id}}" {{(isset($seat)&& $seat->showtime_id==$showtime->id)?'selected':''}}>
                    {{$showtime->start_time}}
                </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="">hàng (chữ cái )</label>
            <input type="text" name="row" class="form-control" value="{{old('row',$seat->row??'')}}" required>
        </div>
        <div class="mb-3">
            <label for="">Số ghế(Số)</label>
            <input type="text" name="column" class="form-control" value="{{old('column',$seat->column??'')}}" required>
        </div>
        <div class="mb-3">
            <select name="is_booked" id="" class="form-control" required>
                <option value="0" {{old('is_booked',$seat->id_booked??'0')=='0'?'selected':''}}>Chưa được đặt</option>
                <option value="1" {{old('is_booked',$seat->id_booked??'0')=='1'?'selected':''}}>Đã được đặt</option>
            </select>
        </div>
        <button type="submit">Lưu</button>
    </form>
</div>
@endsection