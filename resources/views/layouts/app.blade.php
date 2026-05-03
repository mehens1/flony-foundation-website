@php
    $layoutCompanyInformation = $companyInformation ?? null;
    $layoutEmail = $layoutCompanyInformation?->email ?: 'info@flonyfoundation.org';
    $layoutPhone = $layoutCompanyInformation?->phone;
    $layoutPhoneHref = $layoutPhone ? preg_replace('/[^\d+]/', '', $layoutPhone) : null;
    $layoutPhone = $layoutCompanyInformation?->phone;
    
    $layoutSocialLinks = array_filter([
        ['url' => $layoutCompanyInformation?->facebook_url, 'label' => 'facebook', 'icon' => 'fa-facebook-f'],
        ['url' => $layoutCompanyInformation?->instagram_url, 'label' => 'instagram', 'icon' => 'fa-instagram'],
        ['url' => $layoutCompanyInformation?->twitter_url, 'label' => 'twitter', 'icon' => 'fa-twitter'],
        ['url' => $layoutCompanyInformation?->linkedin_url, 'label' => 'linkedin', 'icon' => 'fa-linkedin-in'],
        ['url' => $layoutCompanyInformation?->youtube_url, 'label' => 'youtube', 'icon' => 'fa-youtube'],
    ], fn (array $link): bool => filled($link['url']));
@endphp

<!DOCTYPE html>
<html lang="en" class="">

<head>
    <!-- ============================ Stylesheet, Meta Tag, Title ============================ -->
    <!-- required meta -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- #favicon -->
    <link rel="shortcut icon" href="{{asset('assets/images/logo.png')}}" type="image/x-icon">
    <link rel="icon" href="{{asset('assets/images/logo.png')}}" type="image/x-icon">

    <title>
        @hasSection('title')
            @yield('title') :: Flony Foundation | Women and Youth Empowerment in Nigeria
        @else
            Flony Foundation | Women and Youth Empowerment in Nigeria
        @endif
    </title>


    <meta name="keywords" content="charity, nonprofit, flony, donation, farida, farida jauro, foundation, arewa empowerment">
    <!-- #description -->
    <meta name="description" content="Free Light of Nigerian Youth Foundation (FLONY) is a Non-governmental and Nonprofit Organization which was founded on the 17th May of 2020 with the emphasis of providing positive development that is targeted to reducing the poverty rate in our society and to provide Programmes that are geared to stimulating and building the economy through self-reliance amongst the women and youths across the Nation.">
    <!-- google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Outfit:wght@100..900&display=swap" rel="stylesheet">
    <!-- main css -->
    <link rel="stylesheet" href="{{asset('assets/css/main.css')}}">
    <!-- responsive css -->
    <link rel="stylesheet" href="{{asset('assets/css/responsive.css')}}">
    <!-- update responsive css -->
    <!-- color themes -->
    <link rel="stylesheet" href="{{asset('assets/css/default-theme.css')}}" id="switch-color">
    <!-- want sticky header -->
    <link rel="stylesheet" href="{{asset('assets/css/sticky-header.css')}}">
    <!-- box layout css -->
    <link rel="stylesheet" href="{{asset('assets/css/box-layout.css')}}">
    <!-- dark mode css -->
    <link rel="stylesheet" href="{{asset('assets/css/dark-mode.css')}}">
    <!-- rtl css -->
    <link rel="stylesheet" href="{{asset('assets/css/rtl.css')}}">
    <!-- Toastr css -->
    <link rel="stylesheet" href="{{asset('assets/css/toastr.min.css')}}">
</head>

<body class="">
    <div class="page-wrapper ">
        <!-- ============================ Start Contenet Area ============================ -->

        <!-- ============================ header area ================================== -->
        <!-- ==== topbar start ==== -->
        <div class="topbar topbar--secondary d-none d-lg-block">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="topbar__inner">
                            <div class="row align-items-center">
                                <div class="col-12 col-lg-6 col-xxl-4">
                                    <div class="topbar__list-wrapper">
                                        <ul class="topbar__list">
                                            <li><a href="mailto:{{ $layoutEmail }}"><i
                                                class="fa-regular fa-envelope"></i>{{ $layoutEmail }}</a>
                                            </li>
                                            @if ($layoutPhone)
                                                <li><a href="tel:{{ $layoutPhoneHref }}"><i class="fa-solid fa-phone"></i>{{ $layoutPhone }}</a>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-12 col-xxl-4 d-none d-xxl-block">
                                    <div class="topbar__extra text-center">
                                        <p><i class="icon-heart-hand"></i> Are you ready to help them? Let's become a volunteer!
                                        </p>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 col-xxl-4">
                                    <div class="topbar__items justify-content-end">
                                        
                                        @if ($layoutSocialLinks)
                                            <div class="social">
                                                @foreach ($layoutSocialLinks as $link)
                                                    <a href="{{ $link['url'] }}" target="_blank" aria-label="share us on {{ $link['label'] }}" title="{{ $link['label'] }}">
                                                <i class="fa-brands {{ $link['icon'] }}"></i>
                                            </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ==== / topbar end ==== -->

        <!-- ==== header start ==== -->
        @include('layouts.header')
        <!-- ==== / header end ==== -->

        <!-- ==================== Mobile Menu Start Here ==================== -->
        <!-- ==== mobile menu start ==== -->
        <div class="mobile-menu mobile-menu--primary d-block d-xxl-none">
            <nav class="mobile-menu__wrapper">
                <div class="mobile-menu__header nav-fade">
                    <div class="logo">
                        <a href="/" aria-label="home page" title="logo">
                    <img src="assets/images/logo.png" alt="Image">
                </a>
                    </div>
                    <button aria-label="close mobile menu" class="close-mobile-menu">
                <i class="fa-solid fa-xmark"></i>
            </button>
                </div>
                <div class="mobile-menu__list"></div>
                <div class="mobile-menu__cta nav-fade d-block d-md-none">
                    <a href="donate-us" class="btn--primary ">Donate Now <i class="fa-solid fa-arrow-right"></i></a>
                </div>
                @if ($layoutSocialLinks)
                    <div class="mobile-menu__social social nav-fade">
                        @foreach ($layoutSocialLinks as $link)
                            <a href="{{ $link['url'] }}" target="_blank" aria-label="share us on {{ $link['label'] }}" title="{{ $link['label'] }}">
                        <i class="fa-brands {{ $link['icon'] }}"></i>
                    </a>
                        @endforeach
                    </div>
                @endif
            </nav>
        </div>
        <div class="mobile-menu__backdrop"></div>
        


        @if (!request()->routeIs('home'))
        <section class="common-banner">
            <div class="container">
                <div class="row">
                    <div class="common-banner__content text-center">
                        <span class="sub-title"><i class="icon-donation"></i>Start donating poor people</span>
                        <h2 class="title-animation">@yield('title')</h2>

                        
                    </div>
                </div>
            </div>
            <div class="banner-bg">
                <img src="https://charifund.template.wowtheme7.com/assets/images/banner/banner-bg.png" alt="Image">
            </div>
            <div class="shape">
                <img src="{{asset('assets/images/shape.png')}}" alt="Image">
            </div>
            <div class="sprade" data-aos="zoom-in" data-aos-duration="1000">
                <img src="{{asset('assets/images/sprade-base.png')}}" alt="Image" class="base-img">
            </div>
        </section>
        @endif

        @yield('content')

        <!-- ============================ footer area ================================== -->
        <!-- ==== footer start ==== -->
        @include('layouts.footer')
        <!-- ==== / footer end ==== -->
        <!-- ==== custom cursor start ==== -->
        <div class="mouseCursor cursor-outer"></div>
        <div class="mouseCursor cursor-inner"></div>
        <!-- ==== / custom cursor end ==== -->
        <!-- ==== scroll to top start ==== -->
        <button class="progress-wrap" aria-label="scroll indicator" title="back to top">
    <span></span>
    <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
    </svg>
</button>
        <!-- ==== / scroll to top end ==== -->
        
        <!-- ============================ footer area end ================================== -->

        <!-- ============================ End Contenet area ============================ -->

        <!-- ============================ Start Script area ============================ -->
        <!-- theme preloader Start -->
        <!--========= Start Prealoader ==============-->
        <div class="preloader">
            <i class="icon-donation"></i>
            <p>FLONY FOUNDATION</p>
        </div>
        <!--========= End Prealoader ==============-->
        <!-- theme preloader end -->
        <!-- back to top area Start -->
        <!-- back to top area end -->

        <!-- jquery -->
        <script src="{{asset('assets/js/jquery-3.7.1.min.js')}}"></script>
        <!-- bootstrap five js -->
        <script src="{{asset('assets/js/bootstrap.bundle.min.js')}}"></script>
        <!-- nice select js -->
        <script src="{{asset('assets/js/jquery.nice-select.min.js')}}"></script>
        <!-- magnific popup js -->
        <script src="{{asset('assets/js/jquery.magnific-popup.min.js')}}"></script>
        <!-- swiper slider js -->
        <script src="{{asset('assets/js/swiper-bundle.min.js')}}"></script>
        <!-- viewport js -->
        <script src="{{asset('assets/js/viewport.jquery.js')}}"></script>
        <!-- odometer js -->
        <script src="{{asset('assets/js/odometer.min.js')}}"></script>
        <!-- vanilla tilt js -->
        <script src="{{asset('assets/js/vanilla-tilt.min.js')}}"></script>
        <!-- aos js -->
        <script src="{{asset('assets/js/aos.js')}}"></script>
        <!-- splittext js -->
        <script src="{{asset('assets/js/SplitText.min.js')}}"></script>
        <!-- scrollto js -->
        <script src="{{asset('assets/js/ScrollToPlugin.min.js')}}"></script>
        <!-- scrolltrigger js -->
        <script src="{{asset('assets/js/ScrollTrigger.min.js')}}"></script>
        <!-- gsap js -->
        <script src="{{asset('assets/js/gsap.min.js')}}"></script>
        <!-- ==== / js dependencies end ==== -->
        <!-- template settings js -->
        <script src="{{asset('assets/js/template-settings.js')}}"></script>
        <!-- main js -->
        <script src="{{asset('assets/js/custom.js')}}"></script>
        <!-- Toastr js -->
        <script src="{{asset('assets/js/toastr.min.js')}}"></script>

        <!-- ============================ End Script area ============================ -->
    </div>
</body>

</html>
