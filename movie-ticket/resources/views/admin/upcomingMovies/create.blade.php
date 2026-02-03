@extends('layouts.app')
@section('content')
<div class="container">
    <h1>{{isset($upcomingMovie)?'Sửa phim sắp ra mắt':'Thêm phim sắp ra mắt'}}</h1>
    <form action="{{isset($upcomingMovie)?route('admin.upcomingMovies.update',$upcomingMovie->id) :route('admin.upcomingMovies.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($upcomingMovie))
        @method('PUT')
        @endif
        <div class="mb-3">
            <label for="title">Tiêu đề</label>
            <input type="text" name="title" class="form-control" id="name" required
                value="{{old('title',$upcomingMovie->title??'')}}">
        </div>
        <div class="mb-3">
            <label>Nội dung </label>
            <textarea name="content" class="form-control">
            {{old('content',$upcomingMovie->content??'')}}
            </textarea>
        </div>     
        <div class="mb-3">
            <label>Poster</label>
            <input type="file" name="poster" class="form-control"
                value="{{old('poster',$upcomingMovie->poster??'')}}">
        </div>
          <div class="mb-3">
            <label for="">Ngày phát hành</label>
            <input type="date" name="release_date"
                class="form-control" required
                value="{{old('release_date',$upcomingMovie->release_date??'')}}">
        </div>
        <button type="submit" class="btn btn-success">Lưu</button>
    </form>
</div>
@endsection