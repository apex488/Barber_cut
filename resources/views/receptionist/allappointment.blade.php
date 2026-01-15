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
                <table class="table">
                    <tr>
                        <th>Id</th>
                        <th>Name</th>
                        
                        <th>Date</th>
                        <th>Time</th>
                        <th>Service_Name</th>
                        <th>Stylish_Name</th>
                        <!-- <th>Price</th> -->
                        <th>Number</th>
                        
                        <th>Status</th>
                        <th>Request</th>
                        <th>Request</th>
                        <th>Request</th>
                    </tr>
                    @foreach ($data as $data)
                        <tr>
                            <td>{{$data->id}}</td>
                            <td>{{$data->name}}</td>
                            
                            <td>{{$data->date}}</td>
                            <td>{{$data->time}}</td>
                            <td>{{$data->service?->name}}</td>
                            <td>{{$data->employee?->name}}</td>
                            <!-- <td>{{$data->price}}</td> -->
                            <td>{{$data->number}}</td>
                            
                            <td>
                                <button class="btn " style=" color:white; background-color:orange; ">{{$data->status}}</button>
                            </td>
                            <td>
                                <a class="btn btn-success" href="{{route('apointapped' , $data->id)}}">Confirmed</a>
                            </td>
                            <td>
                                <a class="btn btn-danger" href="{{route('apointcancel' , $data->id)}}">Cancelled</a>
                            </td>
                            <td>
                                <a class="btn btn-primary" href="{{route('apointedit' , $data->id)}}">Rescheduled</a>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
@endsection