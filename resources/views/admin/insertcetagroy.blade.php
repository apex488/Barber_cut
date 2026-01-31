
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
@extends('admin.sidebar')
@section('adminsection')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <h1>Insert <br> Category</h1>
                    <form action="{{route('cetagorysend')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" placeholder="InsertCetagory" class="form-control mt-3 " name="name" >
                                @error('name')
                                   <p class="text-danger">{{$message}}</p> 
                                @enderror

                            </div>
                            <div class="col-md-6">
                                <input type="file" placeholder="InsertImage" class="form-control mt-3 " name="image">
                                 @error('image')
                                   <p class="text-danger">{{$message}}</p> 
                                @enderror
                            </div>
                            <div class="col-md-12">
                                <textarea name="description" placeholder="InsertDescription" class="form-control mt-3"></textarea>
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