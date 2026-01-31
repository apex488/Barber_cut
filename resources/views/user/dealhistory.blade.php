@extends('user.sidebar')
@section('websitesection')
<div class="container">
    <div class="work row text-center">
        <h1>History</h1>
        <div class="col-md-12 mt-4">
            @if (session('success'))
                <div class="alert alert-success" role="alert">
{{session('success')}}
</div>
            @endif
            <table class="table">
                <tr>
                    <th>Id</th>
                    <th>Deal_Name</th>
                    <th>Deal_Buyer_Name</th>
                    <th>Total Amount</th>
                    <th>Invoice</th>
                    <th>Cancel</th>
                </tr>
                @foreach ($data as $data)
                    <tr>
                        <td>{{$data->id}}</td>
                        <td>{{$data->deal->deal_name}}</td>
                        <td>{{ Auth::user()->name }}</td>
                        <td>{{$data->totalamount}}</td>
                        <td>
                            <a class="btn btn-primary" href="{{route('pdf' , $data->id)}}">Get Bill</a>
                        </td>
                        <td>
                            <a class="btn btn-danger" href="{{route('cancel' , $data->id)}}">
                                <i class="fa-solid fa-xmark text-light"></i>
                            </a>
                        </td>
                    </tr>
                    
                @endforeach
            </table>
        </div>
    </div>
</div>    
@endsection