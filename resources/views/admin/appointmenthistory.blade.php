@extends('admin.sidebar')
@section('adminsection')
    <div class="container">
        <div class="row text-center">
            <div class="col-md-12">
                <table class="table">
                    <tr>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Service_Name</th>
                        <th>Stylish_Name</th>
                        <th>Price</th>
                    </tr>
                    @foreach ($data as $data)
                        <tr>
                            <td>{{$data->id}}</td>
                            <td>{{$data->name}}</td>
                            <td>{{$data->date}}</td>
                            <td>{{$data->time}}</td>
                            <td>{{$data->service->name}}</td>
                            <td>{{$data->employee->name}}</td>
                            <td>{{$data->price}}</td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
@endsection