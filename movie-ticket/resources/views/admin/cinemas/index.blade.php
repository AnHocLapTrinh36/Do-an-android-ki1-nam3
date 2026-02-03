@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Danh sách phim</h1>
    <a href="{{route('admin.cinemas.create')}}"class="btn btn-primary">Thêm rạp </a>
    <table class="table mt-3">
        <thead>
            <tr>
                <th>Tên tạp </th>
                <th>Địa chỉ </th>
                <th>Thành phố</th>
                <th>Điện thoại </th>
                <th>Ảnh </th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cinemas as $cinema)
            <tr>
                <td>{{$cinema->name}}</td>
                <td>{{$cinema->address}}</td>
                <td>{{$cinema->city}}</td>
                <td>{{$cinema->phone}}</td>
                <td><img src="{{asset('storage/'.$cinema->image)}}" style="width:200px"></td>
                <td>
                    <a href="{{route('admin.cinemas.edit',$cinema->id)}}"class="btn btn-sm btn-info">Sửa</a>
                    <form action="{{route('admin.cinemas.destroy',$cinema->id)}}"method="POST"style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit"class="btn btn-danger btn-sm">
                            Xóa
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection