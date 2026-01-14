<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="admin/insertstaff.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-4">
                <div class="box">
                    <h1>Insert <br> Staff</h1>
                    <form action="{{route('sendstaff')}}" method="post" enctype="multipart/form-data">
                        @csrf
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
                            <a class="btn" href="{{route('staff')}}">Back</a>
                            <button class="btn">Insert</button>
                    </form>
                </div>
            </div>
            <div class="col-md-4"></div>
        </div>
    </div>
    





<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>