@extends('admin.sidebar')
@section('adminsection')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <h1>Inventory<br> Update</h1>
                    <form action="{{route('inventoryupdate' , $result->id)}}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <select name="supplier_id" class="form-control mt-3">
                                    <option value="">SelectSupplier</option>
                                    @foreach ($data as $data )
                                        <option value="{{$data->id}}" {{$data->id==$result->supplier_id ? 'selected' : ''}}>{{$data->name}}</option>
                                    @endforeach
                                </select>
                                @error('supplier_id')
                                   <p class="text-danger">{{$message}}</p> 
                                @enderror
                                <input type="number" placeholder="ProductQuantity" class="form-control mt-3" name="quantity" value="{{$result->quantity}}">
                                 @error('quantity')
                                   <p class="text-danger">{{$message}}</p> 
                                 @enderror
                            </div>
                            <div class="col-md-6">
                                <input type="text" placeholder="ProductName" class="form-control mt-3 " name="name" value="{{$result->name}}">
                                 @error('name')
                                   <p class="text-danger">{{$message}}</p> 
                                @enderror
                                 <input type="decimal" placeholder="ProductPrice" class="form-control mt-3 " name="price"value="{{$result->price}}">
                                 @error('price')
                                   <p class="text-danger">{{$message}}</p> 
                                @enderror
                            </div>
                            <div class="col-md-12">
                                <select name="category" class="form-control mt-3">
                                    <option value="">Selectcategory</option>
                                    @foreach ($cat as $cat)
                                        <option value="{{$cat->id}}"{{$cat->id==$result->category_id ? 'selected' : ''}}>{{$cat->name}}</option>
                                    @endforeach
                                </select>
                                   @error('category')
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
