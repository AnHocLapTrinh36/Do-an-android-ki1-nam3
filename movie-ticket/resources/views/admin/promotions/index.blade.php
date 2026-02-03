@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Danh sách khuyến mãi</h1>
    <a href="{{route('admin.promotions.create')}}"class="btn btn-primary">Thêm khuyến mãi </a>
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
            @foreach($promotions as $promotion)
            <tr>
                <td>{{$promotion->id}}</td>
                <td>{{$promotion->title}}</td>
                <td><img src="{{asset('storage/'.$promotion->poster)}}" style="width:200px"></td>
                <td>{{$promotion->content}}</td>
                <td>
                    <a href="{{route('admin.promotions.edit',$promotion->id)}}"class="btn btn-sm btn-info">Sửa</a>
                    <form action="{{route('admin.promotions.destroy',$promotion->id)}}"method="POST"style="display:inline-block">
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