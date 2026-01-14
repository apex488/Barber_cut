@extends('admin.sidebar')
@section('adminsection')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <h1>Inventory<br> Send</h1>
@if (session('error'))
                        <div class="alert alert-danger" role="alert">
  {{session('error')}}
</div>
@endif
                    <form action="{{route('formsend' , $result->id)}}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <input type="number" placeholder="ProductQuantity" class="form-control mt-3" name="quantity">
                                 @error('quantity')
                                   <p class="text-danger">{{$message}}</p> 
                                 @enderror
                            </div>
                            <div class="col-md-6">
                                <input type="text" placeholder="ProductName" class="form-control mt-3 " name="name" value="{{$result->name}}">
                                 @error('name')
                                   <p class="text-danger">{{$message}}</p> 
                                @enderror
                            </div>
                            <div class="col-md-3"></div>
                            <div class="col-md-6">
                                <button class="btn">Send</button>
                            </div>
                            <div class="col-md-3"></div>
                        </div>
                    </form>
                </div>
            </div>
           
        </div>
    </div>
@endsection
