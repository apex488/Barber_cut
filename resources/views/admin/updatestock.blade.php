@extends('admin.sidebar')
@section('adminsection')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <h1>Stock<br> Update</h1>
                    <form action="{{route('stockupdate',$data->id)}}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <select name="supplier_id" class="form-control mt-3">
                                    <option value="">SelectSupplier</option>
                                    @foreach ($result as $result)
                                      <option value="{{$result->id}}" {{$result->id==$data->supplier_id ? 'selected' : ''}}>{{$result->name}}</option>  
                                    @endforeach
                                </select>
                                @error('supplier_id')
                                   <p class="text-danger">{{$message}}</p> 
                                @enderror
                                <input type="number" placeholder="ProductQuantity" class="form-control mt-3" name="quantity" value="{{$data->quantity}}">
                                 @error('quantity')
                                   <p class="text-danger">{{$message}}</p> 
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <input type="text" placeholder="ProductName" class="form-control mt-3 " name="name" value="{{$data->name}}">
                                 @error('name')
                                   <p class="text-danger">{{$message}}</p> 
                                @enderror
                                 <input type="decimal" placeholder="ProductPrice" class="form-control mt-3 " name="price" value="{{$data->price}}">
                                 @error('price')
                                   <p class="text-danger">{{$message}}</p> 
                                @enderror
                            </div>
                            <div class="col-md-3"></div>
                            <div class="col-md-6">
                                <button class="btn">Update</button>
                            </div>
                            <div class="col-md-3"></div>
                        </div>
                    </form>
                </div>
            </div>
           
        </div>
    </div>
@endsection
