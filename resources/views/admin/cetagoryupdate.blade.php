<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('admin/insert.css')}}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-4">
                <div class="box">
                    <h1>Update <br> Cetagory</h1>
                    <form action="{{route('updatecetagory',$result->id)}}" method="post" enctype="multipart/form-data">
                        @csrf
                    <input type="text" placeholder="InsertCetagory" class="form-control mt-3" name="name" value="{{$result->name}}">
                    @error('name')
                        <p class="text-warning">{{$message}}</p>
                    @enderror
                    <input type="file" placeholder="Inserticon" class="form-control mt-3" name="image">
                    <img src="{{url('storage/icon/',$result->image)}}" alt="" width="100%" height="100px">
                    @error('image')
                        <p class="text-warning">{{$message}}</p>
                    @enderror
                    <textarea name="description" placeholder="InsertDescription" class="form-control mt-3">{{$result->description}}</textarea>
                      @error('description')
                        <p class="text-warning">{{$message}}</p>
                    @enderror
                    <a class="btn" href="{{route('cetagory')}}">Back</a>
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
