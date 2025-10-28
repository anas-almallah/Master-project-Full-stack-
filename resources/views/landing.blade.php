@extends('layouts.template')
@section('content')
    <!--================ Banner Area =================-->
    <section class="banner_area" id="home">
        <div class="booking_table d_flex align-items-center">
            <div class="overlay bg-parallax" data-stellar-ratio="0.9" data-stellar-vertical-offset="0" data-background=""></div>
            <div class="container">
                <div class="banner_content text-center">
                    <h2>Roomigo</h2>
                    <h5>Book your perfect room easily at the best rates!</h5>
                    <a href="#types" class="btn theme_btn button_hover" 
                       style="display: inline-block; padding: 10px 20px; background-color: #f4a261; color: #fff; text-decoration: none; border-radius: 5px; transition: background-color 0.3s;">
                        Get Started
                    </a>
                </div>
            </div>
        </div>
        <div class="hotel_booking_area position">
            <div class="container">
                <div class="hotel_booking_table">
                    <div class="col-md-12 text-center">
                        <h2>Enjoy Your Holiday With Us</h2>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--================ Banner Area =================-->

    <!--================ Accommodation Area =================-->
    <section class="accomodation_area section_gap" id="types">
        <div class="container">
            <div class="section_title text-center">
                <h2 class="title_color">Room Types</h2>
            </div>
<div class="row mb_30" style="margin: 20px 0;">
    @foreach ($roomTypes as $item)
        <div class="col-lg-4 col-sm-6" style="padding: 15px;">
            <a href="{{ route('detail.room', $item->id) }}" 
               class="room-card" 
               style="position: relative; display: block; text-decoration: none; transition: transform 0.3s ease; margin: 10px 0; border-radius: 10px; overflow: hidden;">

                <div class="hotel_img" style="position: relative; overflow: hidden;">
                    <img src="{{ asset('images/tipekamar/' . $item->foto) }}" 
                         alt="{{ $item->name }}" 
                         class="room-image" 
                         style="width: 100%; height: 300px; object-fit: cover; transition: transform 0.4s ease;">

                    <div style="
                        position: absolute;
                        top: 0;
                        left: 0;
                        width: 100%;
                        height: 100%;
                        background: rgba(0, 0, 0, 0.3);
                        z-index: 1;
                    "></div>
                    <div class="room-info" 
                         style="position: absolute; bottom: 10px; left: 10px; color: #fff; padding: 5px; z-index: 2;">
                        <h4 class="sec_h4" style="margin: 0; font-size: 1.2em; color: #fff;">
                            {{ $item->name }}
                        </h4>
                        <h5 style="margin: 0; color: #fff; font-size: 1.1em;">
                            {{ number_format($item->price, 2) }} JOD/night
                        </h5>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

        </div>
    </section>
    <!--================ Accommodation Area =================-->

    <!--================ Facilities Area =================-->
    <section class="facilities_area section_gap" id="facilities">
        <div class="overlay bg-parallax" data-stellar-ratio="0.8" data-stellar-vertical-offset="0" data-background=""></div>
        <div class="container">
            <div class="section_title text-center">
                <h2 class="title_w">Hotel Facilities</h2>
                <p>Who are in extremely love with eco friendly system.</p>
            </div>
            <div class="row mb_30">
                @foreach ($hotelFacilities as $item)
                    <div class="col-lg-4 col-md-6">
                        <div class="facilities_item">
                            <h4 class="sec_h4">
                                <i class="lnr lnr-star-empty"></i>{{ $item->facility_name }}
                            </h4>
                            <p>{{ $item->detail }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!--================ Facilities Area =================-->

    <!--================ About History Area =================-->
    <section class="about_history_area section_gap" id="about">
        <div class="container">
            <div class="row">
                <div class="col-md-6 d_flex align-items-center">
                    <div class="about_content">
                        <h2 class="title title_color">About Us</h2>
                        <p>
                            Welcome to Roomigo, your trusted partner for simple, secure, and affordable room bookings. We believe that finding the perfect stay should be easy and enjoyable. Whether you're traveling for business, leisure, or adventure, Roomigo connects you with a wide range of hotels, apartments, and resorts to match your needs and budget.
Our mission is to make travel planning effortless by offering transparent prices, verified reviews, and a smooth booking experience — all in one place. With Roomigo, your comfort and satisfaction always come first.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <img class="img-fluid" src="{{ asset('template/image/about_bg.jpg') }}" alt="About Roomigo">
                </div>
            </div>
        </div>
    </section>
    <!--================ About History Area =================-->

    <!--================ JavaScript for Hover Effects =================-->
    <script>
        document.querySelectorAll('.room-card').forEach(card => {
            const img = card.querySelector('.room-image');
            const overlay = card.querySelector('.overlay');
            const hoverDetails = card.querySelector('.hover-details');

            card.addEventListener('mouseenter', () => {
                img.style.transform = 'scale(1.1)';
                overlay.style.background = 'rgba(0, 0, 0, 0.2)'; 
                hoverDetails.style.opacity = '1';
            });

            card.addEventListener('mouseleave', () => {
                img.style.transform = 'scale(1)';
                overlay.style.background = 'rgba(0, 0, 0, 0.2)'; 
                hoverDetails.style.opacity = '0';
            });
        });
    </script>
@endsection
