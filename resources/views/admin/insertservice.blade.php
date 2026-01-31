@extends('admin.sidebar')
@section('adminsection')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <h1>Insert <br> Services</h1>
                    <form action="{{route('servicesend')}}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" placeholder="ServiceName" class="form-control mt-3" name="name">
                        @error('name')
                            <p class="text-warning">{{$message}}</p>
                        @enderror
                        <select name="cetagory" class="form-control mt-3">
                            <option value=""selected disabled>SelectCetagory</option>
                            @foreach ($result as $result )
                                <option value="{{$result->id}}">{{$result->name}}</option>
                            @endforeach
                        </select>
                         @error('cetagory')
                            <p class="text-warning">{{$message}}</p>
                        @enderror
                            <input type="number" placeholder="ServicePrice" class="form-control mt-3" name="price">
                         @error('price')
                            <p class="text-warning">{{$message}}</p>
                        @enderror
                            </div>
                            <div class="col-md-6">
                                <input type="number" placeholder="ServiceDuration" class="form-control mt-3" name="duration">
                         @error('duration')
                            <p class="text-warning">{{$message}}</p>
                        @enderror
                            <select name="stylish" class="form-control mt-3">
                            <option value=""Selected disabled >selectStylish</option>
                            @foreach ($data as $data )
                                <option value="{{$data->id}}">{{$data->name}}</option>
                            @endforeach
                        </select>
                         @error('stylish')
                            <p class="text-warning">{{$message}}</p>
                        @enderror
                            <textarea name="description" placeholder="ServiceDescription" class="form-control mt-3"></textarea>
                         @error('description')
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