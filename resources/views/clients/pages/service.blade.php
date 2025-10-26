@extends('layouts.client')

@section('title', 'Dịch vụ')
@section('breadcrumb', 'Dịch vụ')

@section('content')

        <!-- ABOUT US AREA START -->
        <div class="ltn__about-us-area pb-115">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5 align-self-center">
                        <div class="about-us-img-wrap ltn__img-shape-left  about-img-left">
                            <img src="{{ asset('assets/clients/img/service/11.jpg') }}" alt="Image">
                        </div>
                    </div>
                    <div class="col-lg-7 align-self-center">
                        <div class="about-us-info-wrap">
                            <div class="section-title-area ltn__section-title-2">
                                <h6 class="section-subtitle ltn__secondary-color">// RELIABLE SERVICES</h6>
                                <h1 class="section-title">We are Qualified & Professional.<span>.</span></h1>
                                <p>At V-Fresh, we are committed to delivering not only the freshest produce but also the most reliable service. 
                                    With a team of dedicated experts and strict quality standards, 
                                    we make sure every order brings health and happiness to your family.</p>
                            </div>
                            <div class="about-us-info-wrap-inner about-us-info-devide">
                                <p>We believe that shopping for clean, safe, and nutritious food should be simple, convenient, and worry-free. 
                                    That’s why V-Fresh is here to serve you anytime, anywhere..</p>
                                <div class="list-item-with-icon">
                                    <ul>
                                        <li><a href="contact.html">24/7 Free home delivery</a></li>
                                        <li><a href="team.html">Expert Team</a></li>
                                        <!-- <li><a href="service-details.html">Pure Equipment</a></li> -->
                                        <li><a href="shop.html">Unlimited Product</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ABOUT US AREA END -->

        <!-- SERVICE AREA START (Service 1) -->
        <div class="ltn__service-area section-bg-1 pt-115 pb-70">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title-area ltn__section-title-2 text-center">
                            <h1 class="section-title white-color---">Our Services</h1>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-sm-6">
                        <div class="ltn__service-item-1">
                            <div class="service-item-img">
                                <a href="service-details.html"><img src="{{ asset('assets/clients/img/service/1.jpg') }}" alt="#"></a>
                            </div>
                            <div class="service-item-brief">
                                <h3><a href="service-details.html">Fresh Organic Vegetables</a></h3>
                                <p>Grown naturally, harvested daily, and delivered straight to your 
                                    kitchen – fresh and full of nutrients.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        <div class="ltn__service-item-1">
                            <div class="service-item-img">
                                <a href="service-details.html"><img src="{{ asset('assets/clients/img/service/2.jpg') }}" alt="#"></a>
                            </div>
                            <div class="service-item-brief">
                                <h3><a href="service-details.html">Seasonal Specials</a></h3>
                                <p>From summer tomatoes to winter greens – enjoy the best of each season at its freshest.</p>
                                <br>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        <div class="ltn__service-item-1">
                            <div class="service-item-img">
                                <a href="service-details.html"><img src="{{ asset('assets/clients/img/service/3.jpg') }}" alt="#"></a>
                            </div>
                            <div class="service-item-brief">
                                <h3><a href="service-details.html">Healthy Meal Boxes</a></h3>
                                <p>Curated veggie boxes designed for your weekly meals – easy, convenient, and balanced.</p><br>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        <div class="ltn__service-item-1">
                            <div class="service-item-img">
                                <a href="service-details.html"><img src="{{ asset('assets/clients/img/service/3.jpg') }}" alt="#"></a>
                            </div>
                            <div class="service-item-brief">
                                <h3><a href="service-details.html">Farm-Fresh Fruits</a></h3>
                                <p>Crisp, sweet, and pesticide-free fruits straight from trusted local farms.</p><br><br>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        <div class="ltn__service-item-1">
                            <div class="service-item-img">
                                <a href="service-details.html"><img src="{{ asset('assets/clients/img/service/1.jpg') }}" alt="#"></a>
                            </div>
                            <div class="service-item-brief">
                                <h3><a href="service-details.html">Custom Orders</a></h3>
                                <p>Choose your favorite vegetables and fruits – we pack them just the way you like.</p><br>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6">
                        <div class="ltn__service-item-1">
                            <div class="service-item-img">
                                <a href="service-details.html"><img src="{{ asset('assets/clients/img/service/2.jpg') }}" alt="#"></a>
                            </div>
                            <div class="service-item-brief">
                                <h3><a href="service-details.html">Eco-Friendly Delivery</a></h3>
                                <p>Delivered in sustainable packaging, keeping freshness intact while protecting the environment.</p><br>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- SERVICE AREA END -->

        <!-- OUR JOURNEY AREA START -->
        <!-- <div class="ltn__our-journey-area bg-image bg-overlay-theme-90 pt-280 pb-350 mb-35 plr--9"
            data-bg="img/bg/8.jpg">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="ltn__our-journey-wrap ">
                            <ul>
                                <li><span class="ltn__journey-icon">1900</span>
                                    <ul>
                                        <li>
                                            <div class="ltn__journey-history-item-info clearfix">
                                                <div class="ltn__journey-history-img">
                                                    <img src="img/service/history-1.jpg" alt="#">
                                                </div>
                                                <div class="ltn__journey-history-info">
                                                    <h3>Started Journey</h3>
                                                    <p>Lorem ipsum dolor sit amet, consectetur ad ipisic ing elit, sed
                                                        do eiusmod tempor.</p>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                                <li class="active"><span class="ltn__journey-icon">1950</span>
                                    <ul>
                                        <li>
                                            <div class="ltn__journey-history-item-info clearfix">
                                                <div class="ltn__journey-history-img">
                                                    <img src="img/service/history-1.jpg" alt="#">
                                                </div>
                                                <div class="ltn__journey-history-info">
                                                    <h3>Get Rewards</h3>
                                                    <p>Lorem ipsum dolor sit amet, consectetur ad ipisic ing elit, sed
                                                        do eiusmod tempor.</p>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                                <li><span class="ltn__journey-icon">1994</span>
                                    <ul>
                                        <li>
                                            <div class="ltn__journey-history-item-info clearfix">
                                                <div class="ltn__journey-history-img">
                                                    <img src="img/service/history-1.jpg" alt="#">
                                                </div>
                                                <div class="ltn__journey-history-info">
                                                    <h3>Top Winner</h3>
                                                    <p>Lorem ipsum dolor sit amet, consectetur ad ipisic ing elit, sed
                                                        do eiusmod tempor.</p>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                                <li><span class="ltn__journey-icon">2010</span>
                                    <ul>
                                        <li>
                                            <div class="ltn__journey-history-item-info clearfix">
                                                <div class="ltn__journey-history-img">
                                                    <img src="img/service/history-1.jpg" alt="#">
                                                </div>
                                                <div class="ltn__journey-history-info">
                                                    <h3>Get Rewards</h3>
                                                    <p>Lorem ipsum dolor sit amet, consectetur ad ipisic ing elit, sed
                                                        do eiusmod tempor.</p>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                                <li><span class="ltn__journey-icon">2020</span>
                                    <ul>
                                        <li>
                                            <div class="ltn__journey-history-item-info clearfix">
                                                <div class="ltn__journey-history-img">
                                                    <img src="img/service/history-1.jpg" alt="#">
                                                </div>
                                                <div class="ltn__journey-history-info">
                                                    <h3>Get Rewards</h3>
                                                    <p>Lorem ipsum dolor sit amet, consectetur ad ipisic ing elit, sed
                                                        do eiusmod tempor.</p>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <!-- OUR JOURNEY AREA END -->

@endsection