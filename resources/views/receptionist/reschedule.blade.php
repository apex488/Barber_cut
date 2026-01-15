@extends('receptionist.recepsidebar')
@section('receptionsection')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <h1>Reschedule<br> Form</h1>
                    <form action="{{route('apointupdate' , $data->id)}}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <input type="date" placeholder="Date" class="form-control mt-3" name="date" value="{{$data->date}}" >
                            </div>
                            <div class="col-md-6">
                                <input type="time" placeholder="time" class="form-control mt-3" name="time" value="{{$data->time}}" >
                            </div>

                            <div class="col-md-3"></div>
                            <div class="col-md-6">
                                <button class="btn">Submit</button>
                            </div>
                            <div class="col-md-3"></div>
                        </div>
                    </form>
                </div>
            </div>
           
        </div>
    </div>
@endsection
