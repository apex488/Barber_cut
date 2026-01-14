@extends('user.sidebar')
@section('websitesection')
    <div class="container">
        <div class="row">
           <h1 class="head">User Reviews</h1>
               @foreach ($review as  $review)
               <div class="col-md-6">
                    <div class="review">
                    <h3 class="user">{{$review->name}}</h3>
                     <h5 class="stylish d-flex align-items-center gap-2 mb-2">
                       <i class="fa-solid fa-user-tie"></i> ✅
                       <span class="fw-semibold">
                        {{ $review->stylish->name }}
                      </span>
                    </h5>

                 <h5 class="service d-flex align-items-center gap-2 mb-2">
                    <i class="fa-solid fa-scissors "></i> ✅
                    <span class="fw-semibold">
                     {{ $review->service->name }}
                    </span>
                 </h5>

                  
@php
    $rating = (float) $review->rating;
    $fullStars = (int) floor($rating);
    $halfStar = ($rating - $fullStars) >= 0.5;
    $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
@endphp

<div class="rating">
    @for ($i = 0; $i < $fullStars; $i++)
        <i class="fas fa-star text-warning"></i>
    @endfor

    @if ($halfStar)
        <i class="fas fa-star-half-alt text-warning"></i>
    @endif

    @for ($i = 0; $i < $emptyStars; $i++)
        <i class="far fa-star text-warning"></i>
    @endfor
</div>

                    <p class="msg">
                        <i class="fa-solid fa-comment-dots"></i> ✅

                        {{$review->message}}</p>
                </div>
            </div> 
               @endforeach
        </div>
    </div>
@endsection
