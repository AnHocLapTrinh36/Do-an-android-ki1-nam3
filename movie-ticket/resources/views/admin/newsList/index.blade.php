@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Danh sách tin tức</h1>
    <a href="{{route('admin.newsList.create')}}"class="btn btn-primary">Thêm tin tức </a>
    <table class="table mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tiêu đề </th>
                <th>Poster</th>
                <th>Nội dung</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @foreach($newList as $news)
            <tr>
                <td>{{$news->id}}</td>
                <td>{{$news->title}}</td>
                <td><img src="{{asset('storage/'.$news->poster)}}" style="width:200px"></td>
                <td>{{$news->content}}</td>
                <td>
                    <a href="{{route('admin.newsList.edit',$news->id)}}"class="btn btn-sm btn-info">Sửa</a>
                    <form action="{{route('admin.newsList.destroy',$news->id)}}"method="POST"style="display:inline-block">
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