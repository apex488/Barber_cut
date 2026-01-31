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
                        <th>Number</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Action</th>
                    </tr>
                    @foreach ($result as $result )
                        <tr>
                            <td>{{$result->id}}</td>
                            <td>{{$result->name}}</td>
                            <td>{{$result->number}}</td>
                            <td>{{$result->mail}}</td>
                            <td>{{$result->address}}</td>
                              <td>
                                <a class="btn btn-danger" href="{{route('datadelete' ,$result->id)}}"><i class="fa-solid fa-trash-can text-light"></i></a>
                                <a class="btn btn-success" href="{{route('dataedit',$result->id)}}"><i class="fa-solid fa-file-pen text-light"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
@endsection