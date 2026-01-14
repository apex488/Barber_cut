@extends('user.sidebar')
@section('websitesection')
    <div class="container">
        <div class="row" style="margin-top: 80px;  padding-bottom:100px;">
			<h1 style="text-align: center; font-size:58px; font-weight:700; border-bottom:2px solid #bf925b  ">All Deals</h1>
			@foreach ($deal as  $deal)
			<div class="col-md-3 ftco-animate mt-5">
        		<div class="pricing-entry pb-5 text-center">
        			<div>
	        			<h3 class="mb-4">{{$deal->deal_name}}</h3>
						@php
							$amount=$deal->services->sum('price');
						@endphp
	        			<p><span class="price">Rs{{$amount}}</span> <span class="per">/ session</span></p>
	        		</div>
        			<ul>
        			@foreach($deal->services as $service)
                        <li class="list-group-item">
                            {{ $service->name }} 
							<!-- - Rs{{ $service->price }} -->
                        </li>
                    @endforeach
						
        			</ul>
        			<p class="button text-center"><a href="{{route('offer' , $deal->id)}}" class="btn btn-primary px-4 py-3">Get Offer</a></p>
        		</div>
        	</div>
			@endforeach

		</div>
    </div>
@endsection