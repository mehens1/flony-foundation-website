@extends('layouts.app')

@section('content')

@php
    $aboutCompanyInformation = $companyInformation ?? null;
    $aboutPhone = $aboutCompanyInformation?->phone;
    $aboutPhoneHref = $aboutPhone ? preg_replace('/[^\d+]/', '', $aboutPhone) : null;
@endphp

<!-- ==== banner section start ==== -->
<section class="banner-two">
    <div class="banner-two__slider swiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <div class="banner-two__slider-single">
                    <div class="banner-two__slider-bg" data-background="assets/images/banner/banner-two-bg.png">
                    </div>
                    <div class="container">
                        <div class="row">
                            <div class="col-12 col-md-9 col-lg-7 col-xxl-6">
                                <div class="banner-two__slider-content">
                                    <span class="sub-title"><i class="icon-donation"></i>Start donating poor
                                    people</span>
                                    <h1>Giving help <br> To Those <span class="bottom-line">peoples</span> Who Need It.
                                    </h1>
                                    <div class="banner__content-cta cta">
                                        <a href="our-causes" aria-label="about us" title="about us" class="btn--tertiary">Discover More <i
                                            class="fa-solid fa-arrow-right"></i></a>
                                        <a href="contact" aria-label="contact us" title="contact us" class="btn--primary">Get A Quote <i class="fa-solid fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="banner-two__slider-single">
                    <div class="banner-two__slider-bg" data-background="assets/images/banner/banner-one-bg.png">
                    </div>
                    <div class="container">
                        <div class="row">
                            <div class="col-12 col-md-9  col-lg-7 col-xxl-6">
                                <div class="banner-two__slider-content">
                                    <span class="sub-title"><i class="icon-donation"></i>Start donating poor
                                    people</span>
                                    <h1>Giving help <br> To Those <span class="bottom-line">peoples</span> Who Need It.
                                    </h1>
                                    <div class="banner__content-cta cta">
                                        <a href="our-causes" aria-label="about us" title="about us" class="btn--tertiary">Discover More <i
                                            class="fa-solid fa-arrow-right"></i></a>
                                        <a href="contact" aria-label="contact us" title="contact us" class="btn--primary">Get A Quote <i class="fa-solid fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="banner-two__slider-single">
                    <div class="banner-two__slider-bg" data-background="assets/images/banner/banner-two-bg.png">
                    </div>
                    <div class="container">
                        <div class="row">
                            <div class="col-12 col-md-9 col-lg-7 col-xxl-6">
                                <div class="banner-two__slider-content">
                                    <span class="sub-title"><i class="icon-donation"></i>Start donating poor
                                    people</span>
                                    <h1>Giving help <br> To Those <span class="bottom-line">peoples</span> Who Need It.
                                    </h1>
                                    <div class="banner__content-cta cta">
                                        <a href="our-causes" aria-label="about us" title="about us" class="btn--tertiary">Discover More <i
                                            class="fa-solid fa-arrow-right"></i></a>
                                        <a href="contact" aria-label="contact us" title="contact us" class="btn--primary">Get A Quote <i class="fa-solid fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="banner-two__slider-single">
                    <div class="banner-two__slider-bg" data-background="assets/images/banner/banner-one-bg.png">
                    </div>
                    <div class="container">
                        <div class="row">
                            <div class="col-12 col-md-9 col-lg-7 col-xxl-6">
                                <div class="banner-two__slider-content">
                                    <span class="sub-title"><i class="icon-donation"></i>Start donating poor
                                    people</span>
                                    <h1>Giving help <br> To Those <span class="bottom-line">peoples</span> Who Need It.
                                    </h1>
                                    <div class="banner__content-cta cta">
                                        <a href="our-causes" aria-label="about us" title="about us" class="btn--tertiary">Discover More <i
                                            class="fa-solid fa-arrow-right"></i></a>
                                        <a href="contact" aria-label="contact us" title="contact us" class="btn--primary">Get A Quote <i class="fa-solid fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="slider-navigation d-none d-md-flex">
        <button type="button" aria-label="prev slide" title="prev slide" class="prev-banner slider-btn">
        <i class="fa-solid fa-arrow-left"></i>
    </button>
        <button type="button" aria-label="next slide" title="next slide" class="next-banner slider-btn slider-btn-next">
        <i class="fa-solid fa-arrow-right"></i>
    </button>
    </div>
    <div class="shape">
        <img src="assets/images/shape.png" alt="Image">
    </div>
    <div class="shape-left" data-aos="fade-right" data-aos-duration="1000" data-aos-delay="300">
        <img src="assets/images/banner/banner-two-shape.png" alt="Image">
    </div>
    <div class="sprade-shape">
        <img src="assets/images/sprade-base.png" alt="Image" class="base-img" data-aos="zoom-in" data-aos-duration="1000">
    </div>
    <div class="unity">
        <img src="assets/images/unity.png" alt="Image">
    </div>
</section>
<!-- ==== / banner section end ==== -->
<!-- ==== partner section start ==== -->
        

{{-- <div class="partner">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="partner__slider swiper">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="partner__slider-single">
                                        <img src="assets/images/sponsor/one.png" alt="Image">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="partner__slider-single">
                                        <img src="assets/images/sponsor/two.png" alt="Image">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="partner__slider-single">
                                        <img src="assets/images/sponsor/three.png" alt="Image">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="partner__slider-single">
                                        <img src="assets/images/sponsor/four.png" alt="Image">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="partner__slider-single">
                                        <img src="assets/images/sponsor/five.png" alt="Image">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="partner__slider-single">
                                        <img src="assets/images/sponsor/one.png" alt="Image">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="partner__slider-single">
                                        <img src="assets/images/sponsor/two.png" alt="Image">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="partner__slider-single">
                                        <img src="assets/images/sponsor/three.png" alt="Image">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="partner__slider-single">
                                        <img src="assets/images/sponsor/four.png" alt="Image">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="partner__slider-single">
                                        <img src="assets/images/sponsor/five.png" alt="Image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}
        
        <section class="help">
            <div class="container">
                <div class="row align-items-center gutter-40">
                    <div class="col-12 col-lg-5 col-xxl-6 d-none d-lg-block">
                        <div class="help__thumb">
                            <div class="help__thumb-inner">
                                <div class="thumb-top thumb">
                                    <img src="{{ asset('assets/images/help/thumb-top.png') }}" alt="FLONY outreach support">
                                </div>
                                <div class="thumb-lg thumb" data-aos="fade-left" data-aos-duration="1000">
                                    <img src="{{ asset('assets/images/about_hajj_farida_musa_jauro.jpeg') }}" alt="FLONY community empowerment">
                                </div>
                                <div class="thumb thumb-bottom">
                                    <img src="{{ asset('assets/images/help/thumb-bottom.png') }}" alt="FLONY foundation service">
                                </div>
                                <div class="line">
                                    <img src="{{ asset('assets/images/help/line.png') }}" alt="Image">
                                </div>
                                <div class="grid-line">
                                    <img src="{{ asset('assets/images/help/grid.png') }}" alt="Image" class="base-img">
                                </div>
                                <div class="vertical-text">
                                    <h5>Empowering <span>Women</span> and Youths</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-7 col-xxl-6">
                        <div class="help__content">
                            <span class="sub-title"><i class="icon-donation"></i>About FLONY Foundation</span>
                            <h2 class="title-animation">Building self-reliance among <span>women</span> and youths</h2>
                            <p>
                                Free Light of Nigerian Youth Foundation (FLONY) is a non-governmental and nonprofit organization founded on 17 May 2020. The foundation focuses on positive development that reduces poverty and supports programmes that stimulate the economy through self-reliance among women and youths across Nigeria.
                            </p>
                            <div class="help__content-icon-group">
                                <div class="help__content-icon">
                                    <div class="thumb">
                                        <i class="icon-make-donation"></i>
                                    </div>
                                    <div class="content">
                                        <h6>Founded In 2020</h6>
                                        <p>Created to support vulnerable women, orphans and youths through practical development programmes.</p>
                                    </div>
                                </div>
                                <div class="help__content-icon">
                                    <div class="thumb">
                                        <i class="icon-support-heart"></i>
                                    </div>
                                    <div class="content">
                                        <h6>Nonprofit Service</h6>
                                        <p>Guided by education, advocacy and research for long-term community empowerment.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="help__content-list">
                                <ul>
                                    <li><i class="fa-solid fa-circle-check"></i> Reducing poverty through skills and entrepreneurship development.</li>
                                    <li><i class="fa-solid fa-circle-check"></i> Equipping women and youths to become self-employed and productive.</li>
                                    <li><i class="fa-solid fa-circle-check"></i> Promoting peace building, civic education and social cohesion.</li>
                                </ul>
                            </div>
                            <div class="help__content-cta cta">
                                <a href="{{ route('contact') }}" aria-label="contact FLONY Foundation" title="contact us" class="btn--primary">Contact Us</a>
                                <div class="contact-btn">
                                    <div class="contact-icon">
                                        <i class="icon-phone"></i>
                                    </div>
                                    <div class="contact-content">
                                        @if ($aboutPhone)
                                            <p>Phone</p>
                                            <a href="tel:{{ $aboutPhoneHref }}">{{ $aboutPhone }}</a>
                                        @else
                                            <p>Email</p>
                                            <a href="mailto:info@flonyfoundation.org">info@flonyfoundation.org</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hand">
                <img src="{{ asset('assets/images/help/hand.png') }}" alt="Image">
            </div>
            <div class="parasuit">
                <img src="{{ asset('assets/images/parasuit.png') }}" alt="Image">
            </div>
            <div class="spade">
                <img src="{{ asset('assets/images/help/spade.png') }}" alt="Image">
            </div>
        </section>
        
        <section class="difference">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-lg-10 col-xl-8">
                        <div class="section__header text-center" data-aos="fade-up" data-aos-duration="1000">
                            <span class="sub-title"><i class="icon-donation"></i>Start donating poor
                            people</span>
                            <h2 class="title-animation">Charity With Difference</h2>
                            <p>Join our monthly giving program to provide consistent support to our initiatives. Regular contributions, no matter the size, help us plan and sustain long-term projects.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="difference__inner">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="difference__slider swiper">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="difference__single-wrapper">
                                            <div class="difference__single difference__single-first" data-background="assets/images/difference/bg-one.png">
                                                <div class="difference__single-thumb">
                                                    <i class="icon-education"></i>
                                                </div>
                                                <div class="difference__single-content">
                                                    <h5><a href="cause-details">Child Education</a></h5>
                                                    <p>Set up a secure and user-friendly online donation platform that accepts multiple
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="difference__single-wrapper">
                                            <div class="difference__single difference__single-second" data-background="assets/images/difference/bg-two.png">
                                                <div class="difference__single-thumb">
                                                    <i class="icon-food"></i>
                                                </div>
                                                <div class="difference__single-content">
                                                    <h5><a href="cause-details">Healthy Food</a></h5>
                                                    <p>Set up a secure and user-friendly online donation platform that accepts multiple
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="difference__single-wrapper">
                                            <div class="difference__single difference__single-third " data-background="assets/images/difference/bg-three.png">
                                                <div class="difference__single-thumb">
                                                    <i class="icon-health"></i>
                                                </div>
                                                <div class="difference__single-content">
                                                    <h5><a href="cause-details">Medical Care</a></h5>
                                                    <p>Set up a secure and user-friendly online donation platform that accepts multiple
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="difference__single-wrapper">
                                            <div class="difference__single difference__single-first" data-background="assets/images/difference/bg-one.png">
                                                <div class="difference__single-thumb">
                                                    <i class="icon-education"></i>
                                                </div>
                                                <div class="difference__single-content">
                                                    <h5><a href="cause-details">Child Education</a></h5>
                                                    <p>Set up a secure and user-friendly online donation platform that accepts multiple
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="difference__single-wrapper">
                                            <div class="difference__single difference__single-second" data-background="assets/images/difference/bg-two.png">
                                                <div class="difference__single-thumb">
                                                    <i class="icon-food"></i>
                                                </div>
                                                <div class="difference__single-content">
                                                    <h5><a href="cause-details">Healthy Food</a></h5>
                                                    <p>Set up a secure and user-friendly online donation platform that accepts multiple
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="difference__single-wrapper">
                                            <div class="difference__single difference__single-third " data-background="assets/images/difference/bg-three.png">
                                                <div class="difference__single-thumb">
                                                    <i class="icon-health"></i>
                                                </div>
                                                <div class="difference__single-content">
                                                    <h5><a href="cause-details">Medical Care</a></h5>
                                                    <p>Set up a secure and user-friendly online donation platform that accepts multiple
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="slider-navigation">
                    <button type="button" aria-label="prev slide" title="prev slide" class="prev-difference slider-btn">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>
                    <button type="button" aria-label="next slide" title="next slide" class="next-difference slider-btn slider-btn-next">
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
                </div>
            </div>
            <div class="shape-hand" data-aos="fade-right" data-aos-duration="1000" data-aos-delay="300">
                <img src="assets/images/difference/shape-hand.png" alt="Image">
            </div>
        </section>
        
        <!-- ==== / help section end ==== -->
        <!-- ==== cause slider section start ==== -->
        {{-- <section class="cause" data-background="assets/images/cause/cause-bg.png">
            <div class="container">
                <div class="row gutter-30 align-items-center">
                    <div class="col-12 col-md-8 col-xl-7">
                        <div class="section__header">
                            <span class="sub-title"><i class="icon-donation"></i>Start donating poor
                            people</span>
                            <h2 class="title-animation">Help & <span>donate</span> them when they're in need
                            </h2>
                        </div>
                    </div>
                    <div class="col-12 col-md-4 col-xl-5">
                        <div class="slider-navigation">
                            <button type="button" aria-label="prev slide" title="prev slide" class="prev-cause slider-btn">
                            <i class="fa-solid fa-arrow-left"></i>
                        </button>
                            <button type="button" aria-label="next slide" title="next slide" class="next-cause slider-btn slider-btn-next">
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="cause__slider-wrapper">
                            <div class="cause__slider swiper">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="cause__slider-inner">
                                            <div class="cause__slider-single">
                                                <div class="thumb">
                                                    <a href="cause-details">
                                                    <img src="assets/images/cause/one.png" alt="Image">
                                                </a>
                                                    <div class="tag">
                                                        <a href="our-causes">Health</a>
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <h6><a href="cause-details">Children we work with</a></h6>
                                                    <p>Lorem ipsum dolor sit amet, consete sadipscing elitr, sed diam nonum
                                                    </p>
                                                </div>
                                                <div class="cause__slider-cta">
                                                    <div class="cause__progress progress-bar-single">
                                                        <div class="cause-progress__intro">
                                                            <p><span>Donation</span>
                                                                <span class="percent-value">85%</span>
                                                            </p>
                                                        </div>
                                                        <div class="cause-progress__bar">
                                                            <div class="progress-bar-wrapper" data-percent="85%">
                                                                <div class="progress-bar">
                                                                    <div class="progress-bar-percent">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="cause-progress__goal">
                                                            <p>Raised: <span class="raised">$8500</span></p>
                                                            <p>Goal: <span class="goal">$1,0000</span></p>
                                                        </div>
                                                    </div>
                                                    <div class="cause__cta">
                                                        <a href="donate-us" aria-label="donate now" title="donate now" class="btn--secondary">Donate Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="cause__slider-inner">
                                            <div class="cause__slider-single">
                                                <div class="thumb">
                                                    <a href="cause-details">
                                                    <img src="assets/images/cause/two.png" alt="Image">
                                                </a>
                                                    <div class="tag">
                                                        <a href="our-causes">Food</a>
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <h6><a href="cause-details">Help For Education</a></h6>
                                                    <p>Lorem ipsum dolor sit amet, consete sadipscing elitr, sed diam nonum
                                                    </p>
                                                </div>
                                                <div class="cause__slider-cta">
                                                    <div class="cause__progress progress-bar-single">
                                                        <div class="cause-progress__intro">
                                                            <p><span>Donation</span>
                                                                <span class="percent-value">90%</span>
                                                            </p>
                                                        </div>
                                                        <div class="cause-progress__bar">
                                                            <div class="progress-bar-wrapper" data-percent="90%">
                                                                <div class="progress-bar">
                                                                    <div class="progress-bar-percent">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="cause-progress__goal">
                                                            <p>Raised: <span class="raised">$8500</span></p>
                                                            <p>Goal: <span class="goal">$1,0000</span></p>
                                                        </div>
                                                    </div>
                                                    <div class="cause__cta">
                                                        <a href="donate-us" aria-label="donate now" title="donate now" class="btn--secondary">Donate Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="cause__slider-inner">
                                            <div class="cause__slider-single">
                                                <div class="thumb">
                                                    <a href="cause-details">
                                                    <img src="assets/images/cause/three.png" alt="Image">
                                                </a>
                                                    <div class="tag">
                                                        <a href="our-causes">Health</a>
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <h6><a href="cause-details">Help For Food</a></h6>
                                                    <p>Lorem ipsum dolor sit amet, consete sadipscing elitr, sed diam nonum
                                                    </p>
                                                </div>
                                                <div class="cause__slider-cta">
                                                    <div class="cause__progress progress-bar-single">
                                                        <div class="cause-progress__intro">
                                                            <p><span>Donation</span>
                                                                <span class="percent-value">75%</span>
                                                            </p>
                                                        </div>
                                                        <div class="cause-progress__bar">
                                                            <div class="progress-bar-wrapper" data-percent="75%">
                                                                <div class="progress-bar">
                                                                    <div class="progress-bar-percent">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="cause-progress__goal">
                                                            <p>Raised: <span class="raised">$8500</span></p>
                                                            <p>Goal: <span class="goal">$1,0000</span></p>
                                                        </div>
                                                    </div>
                                                    <div class="cause__cta">
                                                        <a href="donate-us" aria-label="donate now" title="donate now" class="btn--secondary">Donate Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="cause__slider-inner">
                                            <div class="cause__slider-single">
                                                <div class="thumb">
                                                    <a href="cause-details">
                                                    <img src="assets/images/cause/four.png" alt="Image">
                                                </a>
                                                    <div class="tag">
                                                        <a href="our-causes">Food</a>
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <h6><a href="cause-details">Give health support</a></h6>
                                                    <p>Lorem ipsum dolor sit amet, consete sadipscing elitr, sed diam nonum
                                                    </p>
                                                </div>
                                                <div class="cause__slider-cta">
                                                    <div class="cause__progress progress-bar-single">
                                                        <div class="cause-progress__intro">
                                                            <p><span>Donation</span>
                                                                <span class="percent-value">65%</span>
                                                            </p>
                                                        </div>
                                                        <div class="cause-progress__bar">
                                                            <div class="progress-bar-wrapper" data-percent="65%">
                                                                <div class="progress-bar">
                                                                    <div class="progress-bar-percent">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="cause-progress__goal">
                                                            <p>Raised: <span class="raised">$8500</span></p>
                                                            <p>Goal: <span class="goal">$1,0000</span></p>
                                                        </div>
                                                    </div>
                                                    <div class="cause__cta">
                                                        <a href="donate-us" aria-label="donate now" title="donate now" class="btn--secondary">Donate Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="cause__slider-inner">
                                            <div class="cause__slider-single">
                                                <div class="thumb">
                                                    <a href="cause-details">
                                                    <img src="assets/images/cause/one.png" alt="Image">
                                                </a>
                                                    <div class="tag">
                                                        <a href="our-causes">Health</a>
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <h6><a href="cause-details">Children we work with</a></h6>
                                                    <p>Lorem ipsum dolor sit amet, consete sadipscing elitr, sed diam nonum
                                                    </p>
                                                </div>
                                                <div class="cause__slider-cta">
                                                    <div class="cause__progress progress-bar-single">
                                                        <div class="cause-progress__intro">
                                                            <p><span>Donation</span>
                                                                <span class="percent-value">85%</span>
                                                            </p>
                                                        </div>
                                                        <div class="cause-progress__bar">
                                                            <div class="progress-bar-wrapper" data-percent="85%">
                                                                <div class="progress-bar">
                                                                    <div class="progress-bar-percent">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="cause-progress__goal">
                                                            <p>Raised: <span class="raised">$8500</span></p>
                                                            <p>Goal: <span class="goal">$1,0000</span></p>
                                                        </div>
                                                    </div>
                                                    <div class="cause__cta">
                                                        <a href="donate-us" aria-label="donate now" title="donate now" class="btn--secondary">Donate Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="cause__slider-inner">
                                            <div class="cause__slider-single">
                                                <div class="thumb">
                                                    <a href="cause-details">
                                                    <img src="assets/images/cause/two.png" alt="Image">
                                                </a>
                                                    <div class="tag">
                                                        <a href="our-causes">Food</a>
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <h6><a href="cause-details">Help For Education</a></h6>
                                                    <p>Lorem ipsum dolor sit amet, consete sadipscing elitr, sed diam nonum
                                                    </p>
                                                </div>
                                                <div class="cause__slider-cta">
                                                    <div class="cause__progress progress-bar-single">
                                                        <div class="cause-progress__intro">
                                                            <p><span>Donation</span>
                                                                <span class="percent-value">90%</span>
                                                            </p>
                                                        </div>
                                                        <div class="cause-progress__bar">
                                                            <div class="progress-bar-wrapper" data-percent="90%">
                                                                <div class="progress-bar">
                                                                    <div class="progress-bar-percent">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="cause-progress__goal">
                                                            <p>Raised: <span class="raised">$8500</span></p>
                                                            <p>Goal: <span class="goal">$1,0000</span></p>
                                                        </div>
                                                    </div>
                                                    <div class="cause__cta">
                                                        <a href="donate-us" aria-label="donate now" title="donate now" class="btn--secondary">Donate Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="cause__slider-inner">
                                            <div class="cause__slider-single">
                                                <div class="thumb">
                                                    <a href="cause-details">
                                                    <img src="assets/images/cause/three.png" alt="Image">
                                                </a>
                                                    <div class="tag">
                                                        <a href="our-causes">Health</a>
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <h6><a href="cause-details">Help For Food</a></h6>
                                                    <p>Lorem ipsum dolor sit amet, consete sadipscing elitr, sed diam nonum
                                                    </p>
                                                </div>
                                                <div class="cause__slider-cta">
                                                    <div class="cause__progress progress-bar-single">
                                                        <div class="cause-progress__intro">
                                                            <p><span>Donation</span>
                                                                <span class="percent-value">75%</span>
                                                            </p>
                                                        </div>
                                                        <div class="cause-progress__bar">
                                                            <div class="progress-bar-wrapper" data-percent="75%">
                                                                <div class="progress-bar">
                                                                    <div class="progress-bar-percent">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="cause-progress__goal">
                                                            <p>Raised: <span class="raised">$8500</span></p>
                                                            <p>Goal: <span class="goal">$1,0000</span></p>
                                                        </div>
                                                    </div>
                                                    <div class="cause__cta">
                                                        <a href="donate-us" aria-label="donate now" title="donate now" class="btn--secondary">Donate Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="cause__slider-inner">
                                            <div class="cause__slider-single">
                                                <div class="thumb">
                                                    <a href="cause-details">
                                                    <img src="assets/images/cause/four.png" alt="Image">
                                                </a>
                                                    <div class="tag">
                                                        <a href="our-causes">Food</a>
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <h6><a href="cause-details">Give health support</a></h6>
                                                    <p>Lorem ipsum dolor sit amet, consete sadipscing elitr, sed diam nonum
                                                    </p>
                                                </div>
                                                <div class="cause__slider-cta">
                                                    <div class="cause__progress progress-bar-single">
                                                        <div class="cause-progress__intro">
                                                            <p><span>Donation</span>
                                                                <span class="percent-value">65%</span>
                                                            </p>
                                                        </div>
                                                        <div class="cause-progress__bar">
                                                            <div class="progress-bar-wrapper" data-percent="65%">
                                                                <div class="progress-bar">
                                                                    <div class="progress-bar-percent">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="cause-progress__goal">
                                                            <p>Raised: <span class="raised">$8500</span></p>
                                                            <p>Goal: <span class="goal">$1,0000</span></p>
                                                        </div>
                                                    </div>
                                                    <div class="cause__cta">
                                                        <a href="donate-us" aria-label="donate now" title="donate now" class="btn--secondary">Donate Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="cause-pagination pagination-one"></div>
                    </div>
                </div>
            </div>
            <div class="spade">
                <img src="assets/images/help/spade.png" alt="Image">
            </div>
        </section> --}}
        <!-- ==== / cause slider section end ==== -->
        <!-- ==== cta section start ==== -->
        <section class="cta-section">
            <div class="container-fluid">
                <div class="row gutter-40">
                    <div class="col-12 col-xxl-4">
                        <div class="cta-section__first cta-section__single">
                            <div class="cta-section__group" data-aos="fade-up" data-aos-duration="1000">
                                <div class="thumb">
                                    <i class="icon-spread-love"></i>
                                </div>
                                <div class="content">
                                    <span>Education, advocacy and research</span>
                                    <h3 class="title-animation">Support empowerment?</h3>
                                </div>
                                <div class="cta-s">
                                    <a href="{{ route('contact') }}" aria-label="contact FLONY Foundation" title="contact us" class="btn--tertiary">Contact Now</a>
                                </div>
                            </div>
                            <div class="cta-img">
                                <img src="{{ asset('assets/images/cta/one.png') }}" alt="FLONY empowerment call to action">
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-xxl-4">
                        <div class="cta-section__center cta-section__single">
                            <div class="cta-img">
                                <img src="{{ asset('assets/images/cta/two.png') }}" alt="FLONY community support" class="parallax-image">
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-xxl-4">
                        <div class="cta-section__last cta-section__single">
                            <div class="cta-section__group" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
                                <div class="thumb">
                                    <i class="icon-spread-love"></i>
                                </div>
                                <div class="content">
                                    <span>Skills, peace and civic responsibility</span>
                                    <h3 class="title-animation">Partner with FLONY?</h3>
                                </div>
                                <div class="cta-s">
                                    <a href="{{ route('contact') }}" aria-label="partner with FLONY Foundation" title="contact us" class="btn--primary">Get In Touch</a>
                                </div>
                            </div>
                            <div class="cta-img">
                                <img src="{{ asset('assets/images/cta/three.png') }}" alt="FLONY partnership call to action">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ==== / cta section end ==== -->
        
        <!-- ==== cause slider two section start ==== -->
        <section class="cause-two">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="cause-two__inner">
                            <div class="slider-navigation">
                                <button type="button" aria-label="prev slide" title="prev slide" class="prev-cause-two slider-btn">
                                <i class="fa-solid fa-arrow-left"></i>
                            </button>
                                <button type="button" aria-label="next slide" title="next slide" class="next-cause-two slider-btn slider-btn-next">
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                            </div>
                            <div class="cause-two__slider swiper">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="cause-two__slider-single">
                                            <div class="cause-thumb">
                                                <img src="assets/images/cause/five.png" alt="Image">
                                                <a href="cause-details">
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="cause-two__slider-single">
                                            <div class="cause-thumb">
                                                <img src="assets/images/cause/six.png" alt="Image">
                                                <a href="cause-details">
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="cause-two__slider-single">
                                            <div class="cause-thumb">
                                                <img src="assets/images/cause/seven.png" alt="Image">
                                                <a href="cause-details">
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="cause-two__slider-single">
                                            <div class="cause-thumb">
                                                <img src="assets/images/cause/five.png" alt="Image">
                                                <a href="cause-details">
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="cause-two__slider-single">
                                            <div class="cause-thumb">
                                                <img src="assets/images/cause/six.png" alt="Image">
                                                <a href="cause-details">
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="cause-two__slider-single">
                                            <div class="cause-thumb">
                                                <img src="assets/images/cause/seven.png" alt="Image">
                                                <a href="cause-details">
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="cause-two__content-slider swiper">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="cause-content">
                                        <h4>old people & Child trouble</h4>
                                        <p>Child & old care</p>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="cause-content">
                                        <h4>old people & Child trouble</h4>
                                        <p>Child & old care</p>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="cause-content">
                                        <h4>old people & Child trouble</h4>
                                        <p>Child & old care</p>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="cause-content">
                                        <h4>old people & Child trouble</h4>
                                        <p>Child & old care</p>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="cause-content">
                                        <h4>old people & Child trouble</h4>
                                        <p>Child & old care</p>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="cause-content">
                                        <h4>old people & Child trouble</h4>
                                        <p>Child & old care</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ==== / cause slider two section end ==== -->
        <!-- ==== difference two section start ==== -->
        <section class="difference-two">
            <div class="container">
                <div class="row gutter-40 align-items-center">
                    <div class="col-12 col-lg-4 col-xxl-5 d-none d-lg-block">
                        <div class="difference-two__thumb-wrapper">
                            <div class="difference-two__thumb">
                                <div class="thumb-lg" data-aos="fade-right" data-aos-duration="1000">
                                    <img src="{{ asset('assets/images/difference/thumb-sm.png') }}" alt="FLONY mission in action">
                                    <div class="grid-line">
                                        <img src="{{ asset('assets/images/help/grid.png') }}" alt="Image" class="base-img">
                                    </div>
                                </div>
                                <div class="thumb-sm" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
                                    <img src="{{ asset('assets/images/difference/thumb-lg.png') }}" alt="FLONY community work">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-8 col-xxl-7">
                        <div class="difference-two__content" data-aos="fade-up" data-aos-duration="1000">
                            <span class="sub-title"><i class="icon-donation"></i>Our Direction</span>
                            <h2 class="title-animation">Guided by <span>mission</span>, vision and service</h2>
                            <p>
                                FLONY Foundation is a well guided organization whose objectives cut across areas of development aimed at making women and youths skilled, equipped and able to function as self-employed people.
                            </p>
                            <div class="difference-two__inner cta">
                                <div class="difference-two__inner-content">
                                    <div class="difference-two__tab">
                                        <div class="difference-two__tab-btns">
                                            <button class="difference-two__tab-btn active" data-target="#mission" aria-label="mission" title="mission">Our Mission</button>
                                            <button class="difference-two__tab-btn" data-target="#vision" aria-label="vision" title="vision">Our Vision</button>
                                            <button class="difference-two__tab-btn" data-target="#values" aria-label="values" title="values">Our Values</button>
                                        </div>
                                        <div class="difference-two__tab-content">
                                            <div class="difference-two__content-single" id="mission">
                                                <ul>
                                                    <li><i class="fa-solid fa-check"></i>Improve economic stability for vulnerable women, orphans and youths.</li>
                                                    <li><i class="fa-solid fa-check"></i>Advance community development through education, advocacy and research.</li>
                                                    <li><i class="fa-solid fa-check"></i>Build skills that support self-employment and productivity.</li>
                                                </ul>
                                            </div>
                                            <div class="difference-two__content-single" id="vision">
                                                <ul>
                                                    <li><i class="fa-solid fa-check"></i>Challenge the status quo in Nigeria's young population.</li>
                                                    <li><i class="fa-solid fa-check"></i>Foster responsibility, dedication, passion, service and collaboration.</li>
                                                    <li><i class="fa-solid fa-check"></i>Raise a generation equipped with values and practical skills.</li>
                                                </ul>
                                            </div>
                                            <div class="difference-two__content-single" id="values">
                                                <ul>
                                                    <li><i class="fa-solid fa-check"></i>Service to women, youths, children and vulnerable communities.</li>
                                                    <li><i class="fa-solid fa-check"></i>Peace building, mediation, dialogue and inter-cultural harmony.</li>
                                                    <li><i class="fa-solid fa-check"></i>Good governance, civic education and social accountability.</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="difference-two__card">
                                    <div class="card-group">
                                        <div class="thumb">
                                            <i class="icon-education"></i>
                                        </div>
                                        <div class="content">
                                            <h6>Education</h6>
                                            <p>Advocacy & Research</p>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="card-group card-group-alt">
                                        <div class="thumb">
                                            <i class="icon-fund"></i>
                                        </div>
                                        <div class="content">
                                            <h6>Self-Reliance</h6>
                                            <p>Skills & Enterprise</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="spade">
                <img src="{{ asset('assets/images/spade-green-two.png') }}" alt="Image">
            </div>
        </section>
        <!-- ==== / difference two section end ==== -->

        <!-- ==== blog section start ==== -->
        {{-- <section class="blog">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-8 col-xl-7">
                        <div class="section__header text-center" data-aos="fade-up" data-aos-duration="1000">
                            <span class="sub-title"><i class="icon-donation"></i>Start donating poor
                            people</span>
                            <h2 class="title-animation">Our Latest <span>News</span> & Articles you like
                            </h2>
                        </div>
                    </div>
                </div>
                <div class="row gutter-40">
                    <div class="col-12 col-lg-6 col-xl-4">
                        <div class="blog__single-wrapper" data-aos="fade-up" data-aos-duration="1000">
                            <div class="blog__single van-tilt">
                                <div class="blog__single-thumb">
                                    <a href="blog-details">
                                    <img src="assets/images/blog/one.png" alt="Image">
                                </a>
                                    <div class="tag">
                                        <a href="blog"><i class="fa-solid fa-tags"></i>Health</a>
                                    </div>
                                </div>
                                <div class="blog__single-inner">
                                    <div class="blog__single-meta">
                                        <p><i class="icon-user"></i>Robert Fox</p>
                                        <p><i class="icon-message"></i>Comments (03)</p>
                                    </div>
                                    <div class="blog__single-content">
                                        <h5><a href="blog-details">IT Service Case Studies Accelerate
                                            Business Fly Success Tech</a>
                                        </h5>
                                    </div>
                                    <div class="blog__single-cta">
                                        <a href="blog-details" aria-label="blog details" title="blog details">Read
                                        More<i class="fa-solid fa-circle-arrow-right"></i></a>
                                    </div>
                                </div>
                                <img src="assets/images/blog/spade.png" alt="Image" class="spade-two">
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6 col-xl-4">
                        <div class="blog__single-wrapper" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
                            <div class="blog__single van-tilt">
                                <div class="blog__single-thumb">
                                    <a href="blog-details">
                                    <img src="assets/images/blog/two.png" alt="Image">
                                </a>
                                    <div class="tag">
                                        <a href="blog"><i class="fa-solid fa-tags"></i>Education</a>
                                    </div>
                                </div>
                                <div class="blog__single-inner">
                                    <div class="blog__single-meta">
                                        <p><i class="icon-user"></i>Robert Fox</p>
                                        <p><i class="icon-message"></i>Comments (08)</p>
                                    </div>
                                    <div class="blog__single-content">
                                        <h5><a href="blog-details">IT Service Case Studies Accelerate
                                            Business Fly Success Tech</a>
                                        </h5>
                                    </div>
                                    <div class="blog__single-cta">
                                        <a href="blog-details" aria-label="blog details" title="blog details">Read
                                        More<i class="fa-solid fa-circle-arrow-right"></i></a>
                                    </div>
                                </div>
                                <img src="assets/images/blog/spade.png" alt="Image" class="spade-two">
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6 col-xl-4">
                        <div class="blog__single-wrapper" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="600">
                            <div class="blog__single van-tilt">
                                <div class="blog__single-thumb">
                                    <a href="blog-details">
                                    <img src="assets/images/blog/three.png" alt="Image">
                                </a>
                                    <div class="tag">
                                        <a href="blog"><i class="fa-solid fa-tags"></i>Food</a>
                                    </div>
                                </div>
                                <div class="blog__single-inner">
                                    <div class="blog__single-meta">
                                        <p><i class="icon-user"></i>Robert Fox</p>
                                        <p><i class="icon-message"></i>Comments (13)</p>
                                    </div>
                                    <div class="blog__single-content">
                                        <h5><a href="blog-details">IT Service Case Studies Accelerate
                                            Business Fly Success Tech</a>
                                        </h5>
                                    </div>
                                    <div class="blog__single-cta">
                                        <a href="blog-details" aria-label="blog details" title="blog details">Read
                                        More<i class="fa-solid fa-circle-arrow-right"></i></a>
                                    </div>
                                </div>
                                <img src="assets/images/blog/spade.png" alt="Image" class="spade-two">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="section__cta cta text-center">
                            <a href="blog" aria-label="our blog" title="our blog" class="btn--primary">View
                            All <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="blog-bg">
                <img src="assets/images/blog/blog-bg.png" alt="Image">
            </div>
            <div class="spade">
                <img src="assets/images/blog/spade-base.png" alt="Image" class="base-img">
            </div>
        </section> --}}
        <!-- ==== / blog section end ==== -->
@endsection
