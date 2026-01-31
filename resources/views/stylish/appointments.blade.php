@extends('stylish.stylesidebar')
@section('stylishsection')
    <div class="container">
        <div class="row text-center ">
            <div class="col-md-12">
                @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{session('success')}}
</div>                
                @endif
                <table class="table">
                    <tr>
                        <th>Name</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Service_Name</th>
                        <th>Stylish_Name</th>
                        <th>Price</th>
                        <th>Action</th>
                        
                    </tr>
                    @foreach ($appointments as  $data)
                        <tr>
                            <td>{{$data->name}}</td>
                            <td>{{$data->date}}</td>
                            <td>{{$data->time}}</td>
                            <td>{{$data->service->name}}</td>
                            <td>{{$data->employee->name}}</td>
                            <td>{{$data->price}}</td>
                            <td>
                                <a class="btn btn-primary" href="{{route('complete' ,$data->id)}}">Complete</a>
                            </td>
                           
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
@endsection
