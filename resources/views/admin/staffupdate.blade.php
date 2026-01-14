<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('admin/insertstaff.css')}}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-4">
                <div class="box">
                    <h1>Update <br> Staff</h1>
                    <form action="{{route('staffupdate',$result->id)}}" method="post" enctype="multipart/form-data">
                        @csrf
                            <input type="text" placeholder="EmployeeName" class="form-control mt-3" name="name" value="{{$result->name}}">
                            @error('name')
                                <p class="text-warning">{{$message}}</p>
                            @enderror
                            <input type="text" placeholder="EmployeeNumber" class="form-control mt-3" name="number"  value="{{$result->number}}">
                             @error('number')
                                <p class="text-warning">{{$message}}</p>
                            @enderror
                            <input type="text" placeholder="EmployeeCNIC" class="form-control mt-3" name="cnic" value="{{$result->cnic}}">
                             @error('cnic')
                                <p class="text-warning">{{$message}}</p>
                            @enderror
                            <input type="text" placeholder="EmployeeEmail" class="form-control mt-3" name="mail" value="{{$result->mail}}">
                             @error('mail')
                                <p class="text-warning">{{$message}}</p>
                            @enderror
                            <input type="text" placeholder="EmployeeAddress" class="form-control mt-3" name="address" value="{{$result->address}}">
                             @error('address')
                                <p class="text-warning">{{$message}}</p>
                            @enderror
                          <select name="gender" class="form-control mt-3">
    <option value="" disabled>SelectType</option>
    <option value="Male" {{ $result->gender == 'Male' ? 'selected' : '' }}>Male</option>
    <option value="Female" {{ $result->gender == 'Female' ? 'selected' : '' }}>Female</option>
</select>

                             @error('gender')
                                <p class="text-warning">{{$message}}</p>
                            @enderror
                        <select name="designation" class="form-control mt-3">
    <option value="">Select Designation</option>

    @foreach ($data as $newdata)
        <option value="{{ $newdata->id }}"
            {{ $newdata->id == $result->designation_id ? 'selected' : '' }}>
            {{ $newdata->name }}
        </option>
    @endforeach
</select>

                             @error('designation')
                                <p class="text-warning">{{$message}}</p>
                            @enderror
                            <input type="file" placeholder="EmployeeImage" class="form-control mt-3" name="image">
                            <img src="{{url('storage/staff' , $result->image)}}" alt="" width="100%" height="100px">
                             @error('image')
                                <p class="text-warning">{{$message}}</p>
                            @enderror
                            <a class="btn" href="{{route('staff')}}">Back</a>
                            <button class="btn">Update</button>
                    </form>
                </div>
            </div>
            <div class="col-md-4"></div>
        </div>
    </div>
    





<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>