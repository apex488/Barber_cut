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
                        <th>ServiceName</th>
                        <!-- <th>ServiceCetagory</th> -->
                        <th>ServicePrice</th>
                        <th>ServiceDuration</th>
                        <th>StylishName</th>
                        <!-- <th>ServiceDescription</th> -->
                        <th>Action</th>
                        <th>Add to Deal</th>
                        <th>Deal Name</th>
                    </tr>
                    @foreach ($result as $result )
                        <tr>
                            <td>{{$result->id}}</td>
                            <td>{{$result->name}}</td>
                            <!-- <td>{{$result->cetagory->name}}</td> -->
                            <td>{{$result->price}}</td>
                            <td>{{$result->duration}}</td>
                            <td>{{$result->employee->name}}</td>
                            <!-- <td>{{$result->description}}</td> -->
                            <td>
                                <a class="btn btn-danger" href="{{route('servicedelete' , $result->id)}}"><i class="fa-solid fa-trash-can text-light"></i></a>
                                <a class="btn btn-success" href="{{route('serviceedit', $result->id)}}"><i class="fa-solid fa-file-pen text-light"></i></a>
                            </td>
                            <td><a class="btn btn-primary" href="{{route('dealpage')}}">Deal Form</a></td>
                            <td><a class="btn btn-primary" href="{{route('dealname')}}">Deal Name</a></td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
@endsection