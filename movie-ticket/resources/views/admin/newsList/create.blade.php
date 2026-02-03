@extends('layouts.app')
@section('content')
<div class="container">
    <h1>{{isset($promotion)?'Sửa tin tức':'Thêm tin tức'}}</h1>
    <form action="{{isset($news)?route('admin.newsList.update',$news->id) :route('admin.newsList.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($news))
        @method('PUT')
        @endif
        <div class="mb-3">
            <label for="title">Tiêu đề</label>
            <input type="text" name="title" class="form-control" id="name" required
                value="{{old('title',$news->title??'')}}">
        </div>
        <div class="mb-3">
            <label>Nội dung </label>
            <textarea name="content" class="form-control">
            {{old('content',$news->content??'')}}
            </textarea>
        </div>     
        <div class="mb-3">
            <label>Poster</label>
            <input type="file" name="poster" class="form-control"
                value="{{old('poster',$news->poster??'')}}">
        </div>
        <button type="submit" class="btn btn-success">Lưu tin tức</button>
    </form>
</div>
@endsection