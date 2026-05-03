@php
    $footerCompanyInformation = $companyInformation ?? null;
    $footerAddress = $footerCompanyInformation?->address ?: 'Flony Foundation, Nigeria';
    $footerMapUrl = $footerCompanyInformation?->map_url;
    $footerPhone = $footerCompanyInformation?->phone;
    $footerPhoneHref = $footerPhone ? preg_replace('/[^\d+]/', '', $footerPhone) : null;
    $footerEmail = $footerCompanyInformation?->email ?: 'info@flonyfoundation.org';
    $footerSocialLinks = array_filter([
        ['url' => $footerCompanyInformation?->facebook_url, 'label' => 'facebook', 'icon' => 'fa-facebook-f'],
        ['url' => $footerCompanyInformation?->instagram_url, 'label' => 'instagram', 'icon' => 'fa-instagram'],
        ['url' => $footerCompanyInformation?->twitter_url, 'label' => 'twitter', 'icon' => 'fa-twitter'],
        ['url' => $footerCompanyInformation?->linkedin_url, 'label' => 'linkedin', 'icon' => 'fa-linkedin-in'],
        ['url' => $footerCompanyInformation?->youtube_url, 'label' => 'youtube', 'icon' => 'fa-youtube'],
    ], fn (array $link): bool => filled($link['url']));
@endphp

<footer class="footer-two">
    <div class="container">
        <div class="row align-items-center gutter-30">
            <div class="col-12 col-lg-7 col-xxl-6">
                <div class="footer-two__newsletter-content">
                    <h3 class="title-animation">
                        Subscribe to Our Newsletter
                    </h3>
                    <p>Regular inspections and feedback mechanisms</p>
                </div>
            </div>
            <div class="col-12 col-lg-5 col-xxl-5 offset-xxl-1">
                <div class="footer-two__newsletter-form">
                    <form action="#" method="post">
                        <input type="hidden" name="_token" value="GET51hgOHqFFD8coIhGnwBa8f7nf7HP3FNNU5iV9" autocomplete="off"> <input type="email" required name="subscribe-email" id="subscribeEmail" placeholder="Enter Email">
                        <button type="submit" aria-label="subscribe to our newsletter" title="subscribe to our newsletter" class="btn--primary"> <i
                        class="fa-solid fa-paper-plane"></i>
                </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <hr class="divider">
            </div>
        </div>
        <div class="row gutter-60">
            <div class="col-12 col-md-6 col-xl-3">
                <div class="footer-two__widget" data-aos="fade-up" data-aos-duration="1000">
                    <div class="footer-two__widget-logo">
                        <a href="https://charifund.template.wowtheme7.com">
                    <img src="assets/images/logo-light.png" alt="Image">
                </a>
                    </div>
                    <div class="footer-two__widget-content">
                        <p>Our secure online donation platform allows you to make contributions quickly and safely. Choose from various.
                        </p>
                        @if ($footerSocialLinks)
                            <div class="social">
                                @foreach ($footerSocialLinks as $link)
                                    <a href="{{ $link['url'] }}" target="_blank" aria-label="share us on {{ $link['label'] }}" title="{{ $link['label'] }}">
                                <i class="fa-brands {{ $link['icon'] }}"></i>
                            </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-xl-2 offset-xl-1">
                <div class="footer-two__widget" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                    <div class="footer-two__widget-intro">
                        <h5>Quick Links</h5>
                        <div class="line">
                            <span class="large-line"></span>
                            <span class="small-line"></span>
                            <span class="small-line"></span>
                        </div>
                    </div>
                    <div class="footer-two__widget-content">
                        <ul>
                            <li><a href="about"><i class="fa-solid fa-arrow-right"></i>About Us</a>
                            </li>
                            <li><a href="blog"><i class="fa-solid fa-arrow-right"></i>Our
                            News</a>
                            </li>
                            <li><a href="our-causes"><i class="fa-solid fa-arrow-right"></i>Our
                            Campaign</a>
                            </li>
                            <li><a href="faq"><i class="fa-solid fa-arrow-right"></i>FAQ</a></li>
                            <li><a href="{{ route('contact') }}"><i class="fa-solid fa-arrow-right"></i>Get A
                            Quote</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-xl-3">
                <div class="footer-two__widget footer-two__widget--alternate" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
                    <div class="footer-two__widget-intro">
                        <h5>Our Services</h5>
                        <div class="line">
                            <span class="large-line"></span>
                            <span class="small-line"></span>
                            <span class="small-line"></span>
                        </div>
                    </div>
                    <div class="footer-two__widget-content">
                        <ul>
                            <li><a href="our-causes"><i class="fa-solid fa-arrow-right"></i>Our Causes</a>
                            </li>
                            <li><a href="events"><i class="fa-solid fa-arrow-right"></i>Education
                            Support</a>
                            </li>
                            <li><a href="our-causes"><i class="fa-solid fa-arrow-right"></i>Our
                            Campaign</a>
                            </li>
                            <li><a href="our-causes"><i class="fa-solid fa-arrow-right"></i>Food
                            Support</a>
                            </li>
                            <li><a href="our-causes"><i class="fa-solid fa-arrow-right"></i>Health
                            Support</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-xl-3">
                <div class="footer-two__widget footer-two__widget--alternate" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="600">
                    <div class="footer-two__widget-intro">
                        <h5>Get In Touch</h5>
                        <div class="line">
                            <span class="large-line"></span>
                            <span class="small-line"></span>
                            <span class="small-line"></span>
                        </div>
                    </div>
                    <div class="footer-two__widget-content footer-two__widget-content--contact">
                        <ul>
                            <li>
                                @if ($footerMapUrl)
                                    <a href="{{ $footerMapUrl }}" target="_blank"><i
                                        class="fa-solid fa-location-dot"></i>{{ $footerAddress }}</a>
                                @else
                                    <a href="{{ route('contact') }}"><i
                                        class="fa-solid fa-location-dot"></i>{{ $footerAddress }}</a>
                                @endif
                            </li>
                            @if ($footerPhone)
                                <li><a href="tel:{{ $footerPhoneHref }}"><i class="fa-solid fa-phone"></i>{{ $footerPhone }}</a>
                                </li>
                            @endif
                            <li><a href="mailto:{{ $footerEmail }}"><i
                                class="fa-regular fa-envelope"></i>{{ $footerEmail }}</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-two__copyright">
        <div class="container">
            <div class="row align-items-center gutter-12">
                <div class="col-12 col-lg-6">
                    <div class="footer-two__copyright-inner text-center text-lg-start">
                        <p>Copyright &copy; <span id="copyrightYear"></span> <a href="https://flonyfoundation.org">Flony Foundation</a>. All rights reserved.
                        </p>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="footer__bottom-left">
                        <ul class="footer__bottom-list justify-content-center justify-content-lg-end">
                            <p class="text-white">Website Design @ MEHENS TECHNOLOGIES</p>
                            {{-- <li><a href="terms-conditions">Terms & Conditions</a></li>
                            <li><a href="privacy-policy">Privacy Policy</a></li>
                            <li><a href="privacy-policy">Cookie Settings</a></li> --}}
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="sprade" data-aos="zoom-in" data-aos-duration="1000">
        <img src="assets/images/sprade.png" alt="Image" class="base-img">
    </div>
    <div class="sprade-light" data-aos="zoom-in" data-aos-duration="1000">
        <img src="assets/images/sprade-light.png" alt="Image">
    </div>
</footer>
