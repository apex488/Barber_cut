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
            @if (session('error'))
                <div class="alert alert-danger" role="alert">
  {{session('error')}}
</div>
            @endif
            <table class="table ">
                <tr>
                    <th>Id</th>
                    <th>Name</th>
                    <th>Mail</th>
                    <th>Role</th>
                    <th>Action</th>
                    
                </tr>
                @foreach ($result as $result )
                    <tr>
                        <td>{{$result->id}}</td>
                        <td>{{$result->name}}</td>
                        <td>{{$result->mail}}</td>
                        <td>{{$result->role}}</td>
                        <td>
                            <a href="{{route('userdelete',$result->id)}}"><i class="fa-solid fa-trash-can text-danger"></i></a>||
                            <a href="{{route('useredit',$result->id)}}"><i class="fa-solid fa-file-pen text-success"></i></a>
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
    </div>
</div>
    
@endsection