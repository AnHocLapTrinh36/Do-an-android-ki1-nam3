@extends('layouts.app')
@section('content')
<div class="container">
    <h1>{{isset($promotion)?'Sửa khuyến mãi':'Thêm khuyến mãi mới'}}</h1>
    <form action="{{isset($promotion)?route('admin.promotions.update',$promotion->id) :route('admin.promotions.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($promotion))
        @method('PUT')
        @endif
        <div class="mb-3">
            <label for="title">Tiêu đề</label>
            <input type="text" name="title" class="form-control" id="name" required
                value="{{old('title',$promotion->title??'')}}">
        </div>
        <div class="mb-3">
            <label>Nội dung </label>
            <textarea name="content" class="form-control">
            {{old('content',$promotion->content??'')}}
            </textarea>
        </div>     
        <div class="mb-3">
            <label>Poster</label>
            <input type="file" name="poster" class="form-control"
                value="{{old('poster',$promotion->poster??'')}}">
        </div>
        <button type="submit" class="btn btn-success">Lưu khuyến mãi</button>
    </form>
</div>
@endsection