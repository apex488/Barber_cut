@extends('receptionist.recepsidebar')
@section('receptionsection')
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
                        <th>Item_Name</th>
                        <th>Item_Quantity</th>
                        <th>Send Inventory</th>
                    </tr>
                    @foreach ($data as $data)
                        <tr>
                            <th>{{$data->id}}</th>
                            <th>{{$data->productname}}</th>
                            <th>{{$data->quantity}}</th>
                            <th>
                                <a class="btn btn-primary" href="{{route('itemform' , $data->id)}}">Send Items</a>
                            </th>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
@endsection