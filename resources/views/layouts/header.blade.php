@php
    $headerCompanyInformation = $companyInformation ?? null;
    $headerPhone = $headerCompanyInformation?->phone;
    $headerPhoneHref = $headerPhone ? preg_replace('/[^\d+]/', '', $headerPhone) : null;
@endphp

<header class="header header-secondary">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="main-header__menu-box">
                    <nav class="navbar p-0">
                        <div class="navbar-logo">
                            <a href="/">
                        <img src="{{asset('assets/images/logo.png')}}" alt="Logo">
                    </a>
                        </div>
                        <div class="navbar__menu-wrapper">
                            <div class="navbar__menu d-none d-xl-block">
                                <ul class="navbar__list">
                                    <li class="navbar__item nav-fade">
                                        <a href="/">Home</a>
                                    </li>
                                    <li class="navbar__item nav-fade">
                                        <a href="{{ route('about') }}">About Us</a>
                                    </li>
                                    {{-- <li class="navbar__item navbar__item--has-children nav-fade">
                                        <a href="#" aria-label="dropdown menu" class="navbar__dropdown-label dropdown-label-alter">Causes</a>
                                        <ul class="navbar__sub-menu">
                                            <li>
                                                <a href="our-causes">Our Causes</a>
                                            </li>
                                            <li>
                                                <a href="cause-details">Cause Details</a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="navbar__item navbar__item--has-children nav-fade">
                                        <a href="#" aria-label="dropdown menu" class="navbar__dropdown-label dropdown-label-alter">Pages</a>
                                        <ul class="navbar__sub-menu">
                                            <li>
                                                <a href="faq">FAQ</a>
                                            </li>
                                            <li>
                                                <a href="donate-us">Donate Us</a>
                                            </li>
                                            <li>
                                                <a href="become-volunteer">Become Volunteer</a>
                                            </li>
                                            <li class="navbar__item navbar__item--has-children">
                                                <a aria-label="dropdown menu" class="navbar__dropdown-label navbar__dropdown-label-sub">Events</a>
                                                <ul class="navbar__sub-menu navbar__sub-menu__nested">
                                                    <li>
                                                        <a href="events">Events</a>
                                                    </li>
                                                    <li>
                                                        <a href="events-details">Event Details</a>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li class="navbar__item navbar__item--has-children">
                                                <a aria-label="dropdown menu" class="navbar__dropdown-label navbar__dropdown-label-sub">Shop</a>
                                                <ul class="navbar__sub-menu navbar__sub-menu__nested">
                                                    <li>
                                                        <a href="shop">Our Shop</a>
                                                    </li>
                                                    <li>
                                                        <a href="product-details">Product Details</a>
                                                    </li>
                                                    <li>
                                                        <a href="cart">View Cart</a>
                                                    </li>
                                                    <li>
                                                        <a href="checkout">Cehckout</a>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li class="navbar__item navbar__item--has-children">
                                                <a aria-label="dropdown menu" class="navbar__dropdown-label navbar__dropdown-label-sub">Team</a>
                                                <ul class="navbar__sub-menu navbar__sub-menu__nested">
                                                    <li>
                                                        <a href="our-team">Our Teams</a>
                                                    </li>
                                                    <li>
                                                        <a href="team-details">Team Details</a>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li>
                                                <a href="404">Error</a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="navbar__item navbar__item--has-children nav-fade">
                                        <a href="#" aria-label="dropdown menu" class="navbar__dropdown-label dropdown-label-alter">News</a>
                                        <ul class="navbar__sub-menu">
                                            <li>
                                                <a href="blog">News List View</a>
                                            </li>
                                            <li>
                                                <a href="blog-grid">News Grid View</a>
                                            </li>
                                            <li>
                                                <a href="blog-details">News Details</a>
                                            </li>
                                        </ul>
                                    </li> --}}
                                    <li class="navbar__item nav-fade">
                                        <a href="{{ route('contact') }}">Contact Us</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="contact-btn">
                                <div class="contact-icon">
                                    <i class="icon-support"></i>
                                </div>
                                <div class="contact-content">
                                    @if ($headerPhone)
                                        <p>Call Us Now</p>
                                        <a href="tel:{{ $headerPhoneHref }}">{{ $headerPhone }}</a>
                                    @else
                                        <p>Contact Us</p>
                                        <a href="{{ route('contact') }}">Send Message</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="navbar__options">
                            <div class="navbar__mobile-options ">
                                
                                <a href="donate-us" class="btn--primary d-none d-md-flex">Donate Now <i
                                class="fa-solid fa-arrow-right"></i></a>
                            </div>
                            <button class="open-offcanvas-nav d-flex d-xl-none" aria-label="toggle mobile menu" title="open offcanvas menu">
                        <span class="icon-bar top-bar"></span>
                        <span class="icon-bar middle-bar"></span>
                        <span class="icon-bar bottom-bar"></span>
                    </button>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</header>
