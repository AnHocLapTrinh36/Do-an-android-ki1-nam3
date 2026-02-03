@extends('layouts.app')
@section('content')
<form action="{{isset($cinema)?route('admin.cinemas.update',$cinema->id) :route('admin.cinemas.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($cinema))
        @method('PUT')
        @endif
        <div class="mb-3">
            <label for="name">Tên rạp</label>
            <input type="text" name="name" class="form-control" id="name" required
                value="{{old('name',$cinema->name??'')}}">
        </div>
        <div class="mb-3">
            <label>Địa chỉ </label>
            <input name="address" class="form-control"
           value=" {{old('address',$cinema->address??'')}}">
            </input>
        </div>
        <div class="mb-3">
            <label for="">Thành phố</label>
            <input type="text" name="city" class="form-control"
                required value="{{old('city',$cinema->city??'')}}">
        </div>
        <div class="mb-3">
            <label for="">Liên lạc</label>
            <input type="text" name="phone" class="form-control"
                required value="{{old('phone',$cinema->phone??'')}}">
        </div>
        
        <div class="mb-3">
            <label>Ảnh rạp</label>
            <input type="file" name="image" class="form-control"
                value="{{old('image',$cinema->image??'')}}">
        </div>
        <button type="submit" class="btn btn-success">Lưu </button>
    </form>
</div>
@endsection