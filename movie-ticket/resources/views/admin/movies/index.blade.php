@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Danh sách phim</h1>
    <a href="{{route('admin.movies.create')}}"class="btn btn-primary">Thêm phim </a>
    <table class="table mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tiêu đề </th>
                <th>Poster</th>
                <th>Đang chiếu</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @foreach($movies as $movie)
            <tr>
                <td>{{$movie->id}}</td>
                <td>{{$movie->title}}</td>
                <td><img src="{{asset('storage/'.$movie->poster)}}" style="width:200px"></td>
                <td>{{$movie->is_showing?'Có':'Không'}}</td>
                <td>
                    <a href="{{route('admin.movies.edit',$movie->id)}}"class="btn btn-sm btn-info">Sửa</a>
                    <form action="{{route('admin.movies.destroy',$movie->id)}}"method="POST"style="display:inline-block">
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