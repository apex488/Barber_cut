@extends('receptionist.recepsidebar')
@section('receptionsection')
    <div class="container">
        <div class="row text-center">
            <div class="col-md-12">
                <table class="table">
                    <tr>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Mail</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Service_Name</th>
                        <th>Stylish_Name</th>
                        <th>Price</th>
                        <th>Number</th>
                        <th>Message</th>
                        <th>Status</th>
                    </tr>
                    @foreach ($data as $data)
                        <tr>
                            <td>{{$data->id}}</td>
                            <td>{{$data->name}}</td>
                            <td>{{$data->mail}}</td>
                            <td>{{$data->date}}</td>
                            <td>{{$data->time}}</td>
                            <td>{{$data->service?->name}}</td>
                            <td>{{$data->employee?->name}}</td>
                            <td>{{$data->price}}</td>
                            <td>{{$data->number}}</td>
                            <td>{{$data->message}}</td>
                            <td>
                                <button class="btn " style=" color:white; background-color:orange; ">{{$data->status}}</button>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
@endsection