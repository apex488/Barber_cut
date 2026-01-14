@extends('admin.sidebar')
@section('adminsection')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <h1>Update<br> Supplier  </h1>
                    <form action="{{route('dataupdate' , $data->id)}}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" placeholder="SupplierName" class="form-control mt-3 " name="name" value="{{$data->name}}">
                                @error('name')
                                   <p class="text-danger">{{$message}}</p> 
                                @enderror
                                <input type="tel" placeholder="SupplierNumber" class="form-control mt-3 " name="number" value="{{$data->number}}">
                                 @error('number')
                                   <p class="text-danger">{{$message}}</p> 
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <input type="email" placeholder="SupplierEmail" class="form-control mt-3 " name="mail" value="{{$data->mail}}">
                                 @error('mail')
                                   <p class="text-danger">{{$message}}</p> 
                                @enderror
                                <textarea name="address" placeholder="SupplierAddress" class="form-control mt-3 " name="address">
                                    {{$data->address}}"
                                </textarea>
                                 @error('address')
                                   <p class="text-danger">{{$message}}</p> 
                                @enderror
                            </div>
                            <div class="col-md-3"></div>
                            <div class="col-md-6">
                                <button class="btn">update</button>
                            </div>
                            <div class="col-md-3"></div>
                        </div>
                    </form>
                </div>
            </div>
           
        </div>
    </div>
@endsection