@extends('user.sidebar')
@section('websitesection')

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d28964.290389787693!2d67.09477429873402!3d24.845526531872355!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33bea36632ea5%3A0x9a46cc8ddbf2b5fd!2sMehran%20Town%20Korangi%2C%20Karachi%2C%20Pakistan!5e0!3m2!1sen!2s!4v1767456493788!5m2!1sen!2s" width="100%" height="450" style="border:0; margin-top:90px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</div>
     <section class="contact spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <div class="contact__text">
                        <div class="section-title">
                            <span>Information</span>
                            <h2>Contact Us</h2>
                            <p>Providing quality service with customer satisfaction as our priority</p>
                        </div>
                        <ul>
                            <li>
                                <h4>Mehran Town</h4>
                                <p>Street No. 6, 6/D Sector 6 D Korangi, Karachi, Pakistan <br />+92 3188948228</p>
                            </li>
                            <li>
                                <h4>Bilal Colony</h4>
                                <p>Plot L 779, Sector 8B Korangi Industrial Area, Karachi, Pakistan <br />+92 3098720038</p>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
  {{session('success')}}
</div>
                    @endif
                    <div class="contact__form">
                        <form action="{{route('contactform')}}" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-lg-6">
                                    <input type="text" placeholder="Name" name="name">
                                    @error('name')
                                        <p class="text-danger">{{$message}}</p>
                                    @enderror
                                </div>
                                <div class="col-lg-6">
                                    <input type="text" placeholder="Email" name="mail">
                                     @error('mail')
                                        <p class="text-danger">{{$message}}</p>
                                    @enderror
                                </div>
                                <div class="col-lg-12">
                                    <textarea placeholder="Message" name="message"></textarea>
                                     @error('message')
                                        <p class="text-danger">{{$message}}</p>
                                    @enderror
                                    <button type="submit" class="site-btn">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Contact Section End -->
@endsection