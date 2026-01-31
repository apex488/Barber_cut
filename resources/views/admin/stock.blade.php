@extends('admin.sidebar')
@section('adminsection')
    <div class="container">
        <div class="row text-center">
            <div class="col-md-12">
                           @if (session('success'))
                    <div class="alert alert-success" role="alert">
 {{session('success')}}
</div>
                @endif
                           @if (session('alert'))
                    <div class="alert alert-danger" role="alert">
 {{session('alert')}}
</div>
                @endif
                <table class="table">
                    <tr>
                        <th>Id</th>
                        <th>Supplier_name</th>
                        <th>ProductName</th>
                        <th>ProductQuantity</th>
                        <th>Productprice</th>
                        <th>Action</th>
                        <th>Add Stock to Inventory</th>
                    </tr>
                    @foreach ($result as  $result)
                        <tr>
                            <td>{{$result->id}}</td>
                            <td>{{$result->supplier->name}}</td>
                            <td>{{$result->name}}</td>
                            <td @if($result->quantity < 3) style="color:red;font-weight:bold;" @endif>
                            {{$result->quantity}}
                            </td>
                            <td>{{$result->price}}</td>
                             <td>
                                <a class="btn btn-danger" href="{{route('stockdelete' , $result->id)}}"><i class="fa-solid fa-trash-can text-light"></i></a>
                                <a class="btn btn-success" href="{{route('stockedit', $result->id)}}"><i class="fa-solid fa-file-pen text-light"></i></a>
                            </td>
                            <td><a class="btn btn-primary" href="{{route('insertinventory',$result->id)}}">Inventory Form</a></td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
@endsection