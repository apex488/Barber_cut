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
                    <h1>Update <br> Services</h1>
                    <form action="{{route('serviceupdate' , $data->id)}}" method="post">
                        @csrf
                        <input type="text" placeholder="ServiceName" class="form-control mt-3" name="name" value="{{$data->name}}">
                        @error('name')
                            <p class="text-warning">{{$message}}</p>
                        @enderror
                        <select name="cetagory" class="form-control mt-3">
                            <option value=""selected disabled>SelectCetagory</option>
                            @foreach ($result as $newdata )
                                <option value="{{$data->id}}" {{$newdata->id == $data->cetagory_id ? 'selected' : ''}}>  
                                    {{$newdata->name}}
                                </option>
                            @endforeach
                        </select>
                         @error('cetagory')
                            <p class="text-warning">{{$message}}</p>
                        @enderror
                        <input type="number" placeholder="ServicePrice" class="form-control mt-3" name="price" value="{{$data->price}}">
                         @error('price')
                            <p class="text-warning">{{$message}}</p>
                        @enderror
                        <input type="number" placeholder="ServiceDuration" class="form-control mt-3" name="duration" value="{{$data->duration}}">
                         @error('duration')
                            <p class="text-warning">{{$message}}</p>
                        @enderror
                        <select name="stylish" class="form-control mt-3">
                            <option value=""Selected disabled >selectStylish</option>
                            @foreach ($style as $style )
                                <option value="{{$style->id}}" {{$style->id == $data->stylish_id ? 'selected' : ''}}>{{$style->name}}</option>
                            @endforeach
                        </select>
                         @error('stylish')
                            <p class="text-warning">{{$message}}</p>
                        @enderror
                        <textarea name="description" placeholder="ServiceDescription" class="form-control mt-3">
                        {{$data->description}}
                        </textarea>
                         @error('description')
                            <p class="text-warning">{{$message}}</p>
                        @enderror
                        <a class="btn" href="{{route('service')}}">Back</a>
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