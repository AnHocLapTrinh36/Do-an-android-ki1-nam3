@extends('layouts.app')
@section('content')
<div class="container">
    <h1>{{isset($movie)?'Sửa phim':'Thêm phim mới'}}</h1>
    <form action="{{isset($movie)?route('admin.movies.update',$movie->id) :route('admin.movies.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($movie))
        @method('PUT')
        @endif
        <div class="mb-3">
            <label for="title">Tiêu đề</label>
            <input type="text" name="title" class="form-control" id="name" required
                value="{{old('title',$movie->title??'')}}">
        </div>
        <div class="mb-3">
            <label>Mô tả </label>
            <textarea name="description" class="form-control">
            {{old('description',$movie->description??'')}}
            </textarea>
        </div>
        <div class="mb-3">
            <label for="">Thời lượng (phút)</label>
            <input type="number" name="duration" class="form-control"
                required value="{{old('duration',$movie->duration??'')}}">
        </div>
        <div class="mb-3">
            <label for="">Ngày phát hành</label>
            <input type="date" name="release_date"
                class="form-control" required
                value="{{old('release_date',$movie->release_date??'')}}">
        </div>
        <div class="mb-3">
            <label>Poster</label>
            <input type="file" name="poster" class="form-control"
                value="{{old('poster',$movie->poster??'')}}">
        </div>
        <div class="mb-3">
            <label for="">Đang chiếu</label>
            <select name="is_showing" class="form-control">
                <option value="1" {{ old('is_showing', $movie->is_showing ?? '') == 1 ? 'selected' : '' }}>Có</option>
                <option value="0" {{ old('is_showing', $movie->is_showing ?? '') == 0 ? 'selected' : '' }}>Không</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Lưu phim</button>
    </form>
</div>
@endsection