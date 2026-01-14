@extends('user.sidebar')
@section('websitesection')
<div class="container">
    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
                @php
					$amount=$deal->services->sum('price');
				@endphp
            <form action="{{route('dealformsend' , $deal->id)}}" method="post">
                @csrf
                <input type="hidden" name="amount" value="{{ $amount }}">
                <div class="box">
                <h2>Deal Details</h2>
                <h3 >{{$deal->deal_name}}</h3>
                <ul>
                    @foreach ($deal->services as $service )
                        <li> {{$service->name}}  <span>Rs {{$service->price}}</span></li>
                    @endforeach
                </ul>

                <p>Total  <span class="fill">Rs {{$amount}}</span></p>
                <button class="btn">Get Deal</button>
            </div>
            </form>
        </div>
        
        <div class="col-md-3"></div>
    </div>
</div>
@endsection
                
                