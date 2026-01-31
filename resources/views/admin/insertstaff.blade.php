@extends('admin.sidebar')
@section('adminsection')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <h1>Insert <br> Employee</h1>
                    <form action="{{route('sendstaff')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" placeholder="EmployeeName" class="form-control mt-3" name="name">
                            @error('name')
                                <p class="text-warning">{{$message}}</p>
                            @enderror
                                <input type="text" placeholder="EmployeeNumber" class="form-control mt-3" name="number">
                             @error('number')
                                <p class="text-warning">{{$message}}</p>
                            @enderror
                                <input type="text" placeholder="EmployeeCNIC" class="form-control mt-3" name="cnic">
                             @error('cnic')
                                <p class="text-warning">{{$message}}</p>
                            @enderror
                                <input type="text" placeholder="EmployeeEmail" class="form-control mt-3" name="mail">
                             @error('mail')
                                <p class="text-warning">{{$message}}</p>
                            @enderror
                            </div>
                            <div class="col-md-6">
                                <input type="text" placeholder="EmployeeAddress" class="form-control mt-3" name="address">
                             @error('address')
                                <p class="text-warning">{{$message}}</p>
                            @enderror
                            <select name="gender" class="form-control mt-3">
                                <option value="Select" selected disabled>SelectType</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                             @error('gender')
                                <p class="text-warning">{{$message}}</p>
                            @enderror
                            <select name="designation" class="form-control mt-3">
                                <option value="Select Designation" selected disabled>Select Designation</option>
                                @foreach ($result as $result )
                                    <option value="{{$result->id}}">{{$result->name}}</option>
                                @endforeach
                            </select>
                             @error('designation')
                                <p class="text-warning">{{$message}}</p>
                            @enderror
                            <input type="file" placeholder="EmployeeImage" class="form-control mt-3" name="image">
                             @error('image')
                                <p class="text-warning">{{$message}}</p>
                            @enderror
                            </div>
                            <div class="col-md-3"></div>
                            <div class="col-md-6">
                                <button class="btn">Insert</button>
                            </div>
                            <div class="col-md-3"></div>
                        </div>
                    </form>
                </div>
            </div>
           
        </div>
    </div>
@endsection