@extends('admin.sidebar')
@section('adminsection')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <h1>Deal <br>Name</h1>
                    <form action="{{route('dealpageform')}}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <select name="name" class="form-control mt-3" >
                                    <option value="">Select Deal_Name</option>
                                    @foreach ($dealname as $dealname )
                                        <option value="{{$dealname->id}}">{{$dealname->deal_name}}</option>
                                    @endforeach
                                </select>
                             @error('name')
                            <p class="text-danger">{{$message}}</p>
                             @enderror
                            </div>
                            <div class="col-md-6">
                                <select name="service_deal[]" class="form-control mt-3" id="services" multiple>
                                    
                                    @foreach ($service  as  $service)
                                        <option value="{{$service->id}}">{{$service->name}} - Rs {{ $service->price }}</option>
                                    @endforeach
                                </select>
                                 @error('service_deal')
                            <p class="text-danger">{{$message}}</p>
                             @enderror
                            </div>
                        </div>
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
