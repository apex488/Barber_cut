@extends('admin.sidebar')
@section('adminsection')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <h1>Inventory<br> Form</h1>
                                               @if (session('error'))
                    <div class="alert alert-danger" role="alert">
 {{session('error')}}
</div>
                @endif
                    <form action="{{route('inventoryform' , $stock->id)}}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <select name="supplier_id" class="form-control mt-3">
                                    <option value="">SelectSupplier</option>
                                    @foreach ($data as $data )
                                        <option value="{{$data->supplier->id}}"{{$data->supplier->id == $data->supplier->id ? 'selected' : '' }}>{{$data->supplier->name}}</option>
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
                            <div class="col-md-12">
                                <select name="category" class="form-control mt-3">
                                    <option value="">Selectcategory</option>
                                    @foreach ($category as $cat )
                                        <option value="{{$cat->id}}">{{$cat->name}}</option>
                                    @endforeach

                                </select>
                                   @error('category')
                                   <p class="text-danger">{{$message}}</p> 
                                   @enderror
                            </div>
                            <div class="col-md-3"></div>
                            <div class="col-md-6">
                                <button class="btn">Submit</button>
                            </div>
                            <div class="col-md-3"></div>
                        </div>
                    </form>
                </div>
            </div>
           
        </div>
    </div>
@endsection
