@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Danh sách phim sắp ra mắt</h1>
    <a href="{{route('admin.upcomingMovies.create')}}"class="btn btn-primary">Thêm phim sắp ra mắt </a>
    <table class="table mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tiêu đề </th>
                <th>Poster</th>
                <th>Nội dung</th>
                <th>Ngày phát hành</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @foreach($upcomingMovies as $upcomingMovie)
            <tr>
                <td>{{$upcomingMovie->id}}</td>
                <td>{{$upcomingMovie->title}}</td>
                <td><img src="{{asset('storage/'.$upcomingMovie->poster)}}" style="width:200px"></td>
                <td>{{$upcomingMovie->content}}</td>
                <td>{{$upcomingMovie->release_date}}</td>
                <td>
                    <a href="{{route('admin.upcomingMovies.edit',$upcomingMovie->id)}}"class="btn btn-sm btn-info">Sửa</a>
                    <form action="{{route('admin.upcomingMovies.destroy',$upcomingMovie->id)}}"method="POST"style="display:inline-block">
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