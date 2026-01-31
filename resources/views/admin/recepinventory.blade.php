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
                <table class="table">
                    <tr>
                        <th>Id</th>
                        <th>Item_Name</th>
                        <th>Item_Quantity</th>
                        <th>Action</th>
                    </tr>
                    @foreach ($data as $data)
                        <tr>
                            <td>{{$data->id}}</td>
                            <td>{{$data->productname}}</td>
                            <td>{{$data->quantity}}</td>
                            <td>
                                <a class="btn btn-danger" href="{{route('recephistorydelete', $data->id)}}"><i class="fa-solid fa-dumpster text-light"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
@endsection
