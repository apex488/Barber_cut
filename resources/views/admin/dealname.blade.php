@extends('admin.sidebar')
@section('adminsection')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <h1>Deal <br>Name</h1>
                    <form action="{{route('dealnameform')}}" method="post">
                        @csrf
                        <input type="text" placeholder="DealName" class="form-control mt-3" name="name">
                        @error('name')
                            <p class="text-danger">{{$message}}</p>
                        @enderror
                        <div class="row">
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
