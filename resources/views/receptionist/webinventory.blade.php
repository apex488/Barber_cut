
@extends('receptionist.recepsidebar')
@section('receptionsection')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <h1>Inventory Send <br>Into Shop</h1>
                    <form action="{{route('sendshop' , $result->id)}}" method="post" >
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" placeholder="ItemName" class="form-control mt-3 " name="name" value="{{$result->productname}}" >
                                @error('name')
                                   <p class="text-danger">{{$message}}</p> 
                                @enderror

                            </div>
                            <div class="col-md-6">
                                <input type="text" placeholder="ItemQuantity" class="form-control mt-3 " name="quantity" value="{{$result->quantity}}">
                                 @error('image')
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