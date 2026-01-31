@extends('receptionist.recepsidebar')
@section('receptionsection')
    <div class="container">
        <div class="row text-center">
            @if (session('success'))
                <div class="alert alert-success" role="alert">
{{session('success')}}
</div>
            @endif
            <div class="col-md-12">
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
                                <a class="btn btn-danger" href="{{route('shophistorydelete' , $data->id)}}"><i class="fa-solid fa-dumpster text-light"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
@endsection