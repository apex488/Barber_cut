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
                        <th>Name</th>
                        <th>Mail</th>
                        <th>Number</th>
                        <th>Address</th>
                        <th>Gender</th>
                        <th>Image</th>
                        <th>Designation</th>
                        <th>Action</th>
                    </tr>
                    @foreach ($result as $result )
                        <tr>
                            <td>{{$result->id}}</td>
                            <td>{{$result->name}}</td>
                            <td>{{$result->mail}}</td>
                            <td>{{$result->number}}</td>
                            <td>{{$result->address}}</td>
                            <td>{{$result->gender}}</td>
                            <td><img src="{{url('storage/staff',$result->image)}}" alt="" style="width:50px ; height:50px;"></td>
                            <td>{{$result->cetagory->name}}</td>
                            <td>
                                <a class="btn btn-danger" href="{{route('staffdelete' ,$result->id)}}"><i class="fa-solid fa-trash-can text-light"></i></a>
                                <a class="btn btn-success" href="{{route('staffedit',$result->id)}}"><i class="fa-solid fa-file-pen text-light"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
@endsection