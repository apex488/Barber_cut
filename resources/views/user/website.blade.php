@extends('user.sidebar')
@section('websitesection')
	<section class="hero-wrap js-fullheight" style="background-image: url(user/images/bg-2.jpg);" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight justify-content-center align-items-center">
          <div class="col-lg-12 ftco-animate d-flex align-items-center">
          	<div class="text text-center">
          		<span class="subheading">Welcome to Haircare</span>
		  				<h1 class="mb-4">We are professional care for your hair</h1>
		  				<p><a href="#" class="btn btn-primary btn-outline-primary px-4 py-2">Book now</a></p>
							</div>
            </div>
          </div>
        </div>
      </div>
    </section>
		
		<section class="ftco-section ftco-no-pt ftco-no-pb">
			<div class="container-fluid px-0">
				<div class="row no-gutters">
					<div class="col-md text-center d-flex align-items-stretch">
						<div class="services-wrap d-flex align-items-center img" style="background-image: url(user/images/formen.jpg);">
							<div class="text">
								<h3>For Men</h3>
								<p><a href="#" class="btn-custom">See pricing <span class="ion-ios-arrow-round-forward"></span></a></p>
							</div>
						</div>
					</div>
					<div class="col-md-3 text-center d-flex align-items-stretch">
						<div class="text-about py-5 px-4">
							<h1 class="logo">
								<a href="#"><span class="flaticon-scissors-in-a-hair-salon-badge"></span>Haircare</a>
							</h1>
							<h2>Welcome to our Salon</h2>
							<p>A small river named Duden flows by their place and supplies it with the necessary regelialia. It is a paradisematic country, in which roasted parts of sentences fly into your mouth. Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
							<p class="mt-3"><a href="#" class="btn btn-primary btn-outline-primary">Read more</a></p>
						</div>
					</div>
					<div class="col-md text-center d-flex align-items-stretch">
						<div class="services-wrap d-flex align-items-center img" style="background-image: url(user/images/forwomen.jpg);">
							<div class="text">
								<h3>For Women</h3>
								<p><a href="#" class="btn-custom">See pricing <span class="ion-ios-arrow-round-forward"></span></a></p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
    
    <section class="services-section ftco-section">
      <div class="container">
      	<div class="row justify-content-center pb-3">
          <div class="col-md-10 heading-section text-center ftco-animate">
          	<span class="subheading">Services</span>
            <h2 class="mb-4">Services Menu</h2>
            <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia</p>
          </div>
        </div>
        <div class="row no-gutters d-flex">
			@foreach ($result as  $result)
		  <div class="col-md-6 col-lg-3 d-flex align-self-stretch ftco-animate">
            <div class="media block-6 services d-block text-center">
              <div class="icon"><span >
				<img src="{{url('storage/icon/'. $result->image)}}" alt="icon" width="100">
			  </span></div>
              <div class="media-body">
                <h3 class="heading mb-3">{{$result->name}}</h3>
                <p>{{$result->description}}</p>
              </div>
            </div>    
          </div>
			@endforeach

        </div>
      </div>
    </section>

    <section class="ftco-section ftco-booking bg-light">
    	<div class="container ftco-relative">
    		<div class="row justify-content-center pb-3">
          <div class="col-md-10 heading-section text-center ftco-animate">
          	<span class="subheading">Booking</span>
            <h2 class="mb-4">Make an Appointment</h2>
            <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia</p>
          </div>
        </div>
        <h3 class="vr">Call Us: 012-3456-7890</h3>
    	<div class="row justify-content-center">
    		<div class="col-md-10 ftco-animate">
				@if (session('success'))
					<div class="alert alert-success" role="alert">
                      {{session('success')}}
            </div>
				@endif
    		<form action="{{route('appointment')}}" class="appointment-form" method="post">
				@csrf
	            <div class="row">
	              <div class="col-sm-6">
	                <div class="form-group">
			              <input type="text" class="form-control" id="appointment_name" placeholder="Name" name="name">
						  @error('name')
							<p class="text-danger">{{$message}}</p>
						  @enderror
			        </div>
	              </div>
	              <div class="col-sm-6">
	                <div class="form-group">
			              <input type="text" class="form-control" id="appointment_email" placeholder="Email" name="mail">
						  @error('mail')
							<p class="text-danger">{{$message}}</p>
						  @enderror
			        </div>
	              </div>
	              <div class="col-sm-6">
	                <div class="form-group">
	                  <input type="text" class="form-control appointment_date" placeholder="Date" name="date">
					  	  @error('date')
							<p class="text-danger">{{$message}}</p>
						  @enderror
	                </div>    
	              </div>
	              <div class="col-sm-6">
	                <div class="form-group">
	                  <input type="text" class="form-control appointment_time" placeholder="Time" name="time">
					  	  @error('time')
							<p class="text-danger">{{$message}}</p>
						  @enderror
	                </div>
	              </div>
	              <div class="col-sm-6">
	                <div class="form-group">
			          <div class="select-wrap">
                      <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                      <select name="service_name" id="serviceselect" class="form-control">
                      	<option value="" selected disabled>Select Service</option>
						@foreach ($service as $service )
							<option value="{{$service->id}}">{{$service->name}}</option>
						@endforeach
                      </select>
					  	  @error('service_name')
							<p class="text-danger">{{$message}}</p>
						  @enderror
                    </div>
			            </div>
	              </div>
	              <div class="col-sm-6">
	                <div class="form-group">
			          <div class="select-wrap">
                      <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                      <select name="stylish_name" id="stylishselect" class="form-control">
                      	<option value="" selected disabled>Select Stylist</option>
                        @foreach ($data as  $data)
							<option value="{{$data->id}}">{{$data->name}}</option>
						@endforeach
                      </select>
					  @error('stylish_name')
							<p class="text-danger">{{$message}}</p>
					  @enderror
                    </div>
			            </div>
	              </div>
	              <div class="col-sm-6">
	                <div class="form-group">
			          <div class="select-wrap">
                      <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                      <select name="price" id="priceselect" class="form-control">
                      	  <option value="" selected disabled>Select ServicePrice</option>
					    @foreach ($services as $item)
                          <option value="{{ $item->id }}">{{ $item->price }}</option>
                         @endforeach
                      </select>
					  @error('price')
							<p class="text-danger">{{$message}}</p>
					  @enderror
                    </div>
			            </div>
	              </div>
	              <div class="col-sm-6">
	                <div class="form-group">
	                  <input type="text" class="form-control" id="phone" placeholder="Phone" name="number">
					  @error('number')
							<p class="text-danger">{{$message}}</p>
					  @enderror
	                </div>
	              </div>
	              <div class="col-md-12">
	              	<div class="form-group">
		                <textarea name="message" id="" cols="30" rows="7" class="form-control" placeholder="Message"></textarea>
						@error('message')
							<p class="text-danger">{{$message}}</p>
					    @enderror
		            </div>
	              </div>
		          </div>
		          <div class="form-group">
	              <input type="submit" value="Make an Appointment" class="btn btn-primary">
	            </div>
	        </form>
<a href="/download-ics/123" class="btn " download="appointment.ics" style="padding:18px 30px; background-color:#BF925B; color:white; display: block; margin: 0 auto;">
    Add to iCal / Apple / Google Calendar
</a>

<script>
document.querySelector('form').addEventListener('submit', function () {

    let date = document.getElementById('appointment_date').value;
    let time = document.getElementById('appointment_time').value;

    let start = date.replace(/-/g, '') + 'T' + time.replace(':', '') + '00';
    let end   = date.replace(/-/g, '') + 'T' + (parseInt(time.split(':')[0])+1) + time.split(':')[1] + '00';

    let icsContent =
`BEGIN:VCALENDAR
VERSION:2.0
BEGIN:VEVENT
SUMMARY:Salon Appointment
DTSTART:${start}
DTEND:${end}
DESCRIPTION:Your salon appointment is scheduled.
END:VEVENT
END:VCALENDAR`;

    let blob = new Blob([icsContent], { type: 'text/calendar' });
    document.getElementById('icalLink').href = URL.createObjectURL(blob);
});
</script>
<script>
document.getElementById('serviceselect').addEventListener('change', function () {
    let id = this.value;

    let selectstylish = document.getElementById('stylishselect');
    let selectprice = document.getElementById('priceselect');

    selectstylish.innerHTML = "<option>Loading...</option>";
    selectprice.innerHTML = "<option>Loading...</option>";

    fetch(`/getstylish-price/${id}`)
        .then(res => res.json())
        .then(data => {

            // Stylish dropdown
            selectstylish.innerHTML = `
                <option value="${data.stylish.id}">
                    ${data.stylish.name}
                </option>
            `;

            // Price dropdown
            selectprice.innerHTML = `
                <option>${data.price}</option>
            `;
        });
});
</script>

    			</div>
    		</div>
    	</div>
</section>


    <section class="ftco-section ftco-team">
    	<div class="container-fluid px-md-5">
    		<div class="row justify-content-center pb-3">
          <div class="col-md-10 heading-section text-center ftco-animate">
          	<span class="subheading">Artistic Director</span>
            <h2 class="mb-4">Makeup Artist</h2>
            <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia</p>
          </div>
        </div>
        <div class="row">
        	<div class="col-md-12 ftco-animate">
        		<div class="carousel-team owl-carousel">
        			@foreach ($employee as $data)
						<div class="item">
	        			<a href="#" class="team text-center">
		        			@php
                             $imgUrl = asset('storage/staff/' . $data->image);
                            @endphp
                            <div class="img" style="background-image: url('{{ $imgUrl }}');"></div>
		        			<h2>{{$data->name}}</h2>
		        			<span class="position">{{$data->cetagory->name}}</span>
		        		</a>
	        		</div>
					@endforeach
        		</div>
        	</div>
        </div>
    	</div>
    </section>

    <section class="ftco-section ftco-no-pt ftco-no-pb">
    	<div class="container">
    		<div class="row no-gutters justify-content-center mb-5 pb-2">
          <div class="col-md-6 text-center heading-section ftco-animate">
          	<span class="subheading">Gallery</span>
            <h2 class="mb-4">Our gallery</h2>
            <p>Separated they live in. A small river named Duden flows by their place and supplies it with the necessary regelialia.</p>
          </div>
        </div>
    	</div>
			<div class="container-fluid p-0">
    		<div class="row no-gutters">
    			<div class="col-md-6 col-lg-3 ftco-animate">
    				<div class="project">
	    				<img src="user/images/work-1.jpg" class="img-fluid" alt="Colorlib Template">
	    				<div class="text">
	    					<span>Stylist</span>
	    					<h3><a href="project.html">Beard</a></h3>
	    				</div>
	    				<a href="user/images/work-1.jpg" class="icon image-popup d-flex justify-content-center align-items-center">
	    					<span class="icon-expand"></span>
	    				</a>
    				</div>
    			</div>
    			<div class="col-md-6 col-lg-3 ftco-animate">
    				<div class="project">
	    				<img src="user/images/work-2.jpg" class="img-fluid" alt="Colorlib Template">
	    				<div class="text">
	    					<span>Beauty</span>
	    					<h3><a href="project.html">Haircut</a></h3>
	    				</div>
	    				<a href="user/images/work-2.jpg" class="icon image-popup d-flex justify-content-center align-items-center">
	    					<span class="icon-expand"></span>
	    				</a>
    				</div>
    			</div>
    			<div class="col-md-6 col-lg-3 ftco-animate">
    				<div class="project">
	    				<img src="user/images/work-3.jpg" class="img-fluid" alt="Colorlib Template">
	    				<div class="text">
	    					<span>Beauty</span>
	    					<h3><a href="project.html">Hairstylist</a></h3>
	    				</div>
	    				<a href="user/images/work-3.jpg" class="icon image-popup d-flex justify-content-center align-items-center">
	    					<span class="icon-expand"></span>
	    				</a>
    				</div>
    			</div>
    			<div class="col-md-6 col-lg-3 ftco-animate">
    				<div class="project">
	    				<img src="user/images/work-4.jpg" class="img-fluid" alt="Colorlib Template">
	    				<div class="text">
	    					<span>Beauty</span>
	    					<h3><a href="project.html">Haircut</a></h3>
	    				</div>
	    				<a href="user/images/work-4.jpg" class="icon image-popup d-flex justify-content-center align-items-center">
	    					<span class="icon-expand"></span>
	    				</a>
    				</div>
    			</div>
    			<div class="col-md-6 col-lg-3 ftco-animate">
    				<div class="project">
	    				<img src="user/images/work-5.jpg" class="img-fluid" alt="Colorlib Template">
	    				<div class="text">
	    					<span>Beauty</span>
	    					<h3><a href="project.html">Makeup</a></h3>
	    				</div>
	    				<a href="user/images/work-5.jpg" class="icon image-popup d-flex justify-content-center align-items-center">
	    					<span class="icon-expand"></span>
	    				</a>
    				</div>
    			</div>
    			<div class="col-md-6 col-lg-3 ftco-animate">
    				<div class="project">
	    				<img src="user/images/work-6.jpg" class="img-fluid" alt="Colorlib Template">
	    				<div class="text">
	    					<span>Fashion</span>
	    					<h3><a href="project.html">Model</a></h3>
	    				</div>
	    				<a href="user/images/work-6.jpg" class="icon image-popup d-flex justify-content-center align-items-center">
	    					<span class="icon-expand"></span>
	    				</a>
    				</div>
    			</div>
    			<div class="col-md-6 col-lg-3 ftco-animate">
    				<div class="project">
	    				<img src="user/images/work-7.jpg" class="img-fluid" alt="Colorlib Template">
	    				<div class="text">
	    					<span>Beauty</span>
	    					<h3><a href="project.html">Makeup</a></h3>
	    				</div>
	    				<a href="user/images/work-7.jpg" class="icon image-popup d-flex justify-content-center align-items-center">
	    					<span class="icon-expand"></span>
	    				</a>
    				</div>
    			</div>
    			<div class="col-md-6 col-lg-3 ftco-animate">
    				<div class="project">
	    				<img src="user/images/work-8.jpg" class="img-fluid" alt="Colorlib Template">
	    				<div class="text">
	    					<span>Beauty</span>
	    					<h3><a href="project.html">Makeup</a></h3>
	    				</div>
	    				<a href="user/images/work-8.jpg" class="icon image-popup d-flex justify-content-center align-items-center">
	    					<span class="icon-expand"></span>
	    				</a>
    				</div>
    			</div>
    		</div>
    	</div>
	</section>
		
	<section class="ftco-section ftco-pricing">
			<div class="container">
				<div class="row justify-content-center pb-3">
          <div class="col-md-10 heading-section text-center ftco-animate">
          	<span class="subheading">Pricing</span>
            <h2 class="mb-4">Our Prices</h2>
            <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia</p>
          </div>
        </div>
        <div class="row">
			@foreach ($deal as  $deal)
			<div class="col-md-3 ftco-animate">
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
	</section>

	<section class="testimony-section bg-light">
      <div class="container">
        <div class="row ftco-animate justify-content-center">
        	<div class="col-md-6 col-lg-5 d-flex">
        		<div class="testimony-img" style="background-image: url(user/images/testimony-img.jpg);"></div>
        	</div>
          <div class="col-md-6 col-lg-7 py-5 pl-md-5">
          	<div class="py-md-5">
	          	<div class="heading-section ftco-animate">
	          		<span class="subheading">Testimony</span>
			          <h2 class="mb-0">Happy Customer</h2>
			        </div>
	            <div class="carousel-testimony owl-carousel ftco-animate">
	              <div class="item">
	                <div class="testimony-wrap pb-4">
	                  <div class="text">
	                    <p class="mb-4">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
	                  </div>
	                  <div class="d-flex">
		                  <div class="user-img" style="background-image: url(user/images/stylist-1.jpg)">
		                  </div>
		                  <div class="pos ml-3">
		                  	<p class="name">Jeff Nucci</p>
		                    <span class="position">Businessman</span>
		                  </div>
		                </div>
	                </div>
	              </div>
	              <div class="item">
	                <div class="testimony-wrap pb-4">
	                  <div class="text">
	                    <p class="mb-4">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
	                  </div>
	                  <div class="d-flex">
		                  <div class="user-img" style="background-image: url(user/images/stylist-2.jpg)">
		                  </div>
		                  <div class="pos ml-3">
		                  	<p class="name">Jeff Nucci</p>
		                    <span class="position">Businessman</span>
		                  </div>
		                </div>
	                </div>
	              </div>
	              <div class="item">
	                <div class="testimony-wrap pb-4">
	                  <div class="text">
	                    <p class="mb-4">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
	                  </div>
	                  <div class="d-flex">
		                  <div class="user-img" style="background-image: url(user/images/stylist-3.jpg)">
		                  </div>
		                  <div class="pos ml-3">
		                  	<p class="name">Jeff Nucci</p>
		                    <span class="position">Businessman</span>
		                  </div>
		                </div>
	                </div>
	              </div>
	              <div class="item">
	                <div class="testimony-wrap pb-4">
	                  <div class="text">
	                    <p class="mb-4">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
	                  </div>
	                  <div class="d-flex">
		                  <div class="user-img" style="background-image: url(user/images/stylist-4.jpg)">
		                  </div>
		                  <div class="pos ml-3">
		                  	<p class="name">Jeff Nucci</p>
		                    <span class="position">Businessman</span>
		                  </div>
		                </div>
	                </div>
	              </div>
	              <div class="item">
	                <div class="testimony-wrap pb-4">
	                  <div class="text">
	                    <p class="mb-4">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
	                  </div>
	                  <div class="d-flex">
		                  <div class="user-img" style="background-image: url(user/images/stylist-5.jpg)">
		                  </div>
		                  <div class="pos ml-3">
		                  	<p class="name">Jeff Nucci</p>
		                    <span class="position">Businessman</span>
		                  </div>
		                </div>
	                </div>
	              </div>
	            </div>
	          </div>
          </div>
        </div>
      </div>
    </section>
@endsection

  
    <button type="button" class="feedback-btn" data-bs-toggle="modal" data-bs-target="#exampleModal">
     💬 Feedback
    </button>

<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
	
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Feedback</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="{{route('feedbacksend')}}" method="post">
          @csrf
          <div class="row">
            <h1>Client Feedback Form</h1>
			@if (session('success'))
				<div class="alert alert-success" role="alert">
  {{session('success')}}
</div>
			@endif
            <div class="col-md-6">
              <input type="text" placeholder="Enter Your Name" class="form-control mt-3" name="name">
			  @error('name')
				<p class="text-danger">{{$message}}</p>
			  @enderror
            </div>
            <div class="col-md-6">
              <select name="stylish" class="form-control mt-3">
                <option value="">Select Stylish</option>
                @foreach ($worker as  $worker)
                  <option value="{{$worker->id}}">{{$worker->name}}</option>
                @endforeach
              </select>
			   @error('stylish')
				<p class="text-danger">{{$message}}</p>
			  @enderror
            </div>
            <div class="col-md-6">
              <select name="service" class="form-control mt-3">
                <option value="">Select Service</option>
                @foreach ($secserve as  $service)
                  <option value="{{$service->id}}">{{$service->name}}</option>
                @endforeach
              </select>
			  @error('service')
				<p class="text-danger">{{$message}}</p>
			  @enderror
            </div>
            <div class="col-md-6">
              <select name="rating" class="form-control mt-3">
                <option value="">Give rating</option>
                  <option value="5">⭐⭐⭐⭐⭐ 5</option>
                  <option value="4">⭐⭐⭐⭐ 4</option>
                  <option value="3">⭐⭐⭐ 3</option>
                  <option value="2">⭐⭐ 2</option>
                  <option value="1">⭐ 1</option>
               
              </select>
			   @error('rating')
				<p class="text-danger">{{$message}}</p>
			  @enderror
            </div>
            <div class="col-md-12">
              <textarea name="message" placeholder="Share your thoughts with us..." class="form-control mt-3"></textarea>
			   @error('message')
				<p class="text-danger">{{$message}}</p>
			  @enderror
            </div>
            <button class="btn">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

 

