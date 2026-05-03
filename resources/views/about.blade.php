@extends('layouts.app')

@section('title', 'About Us')

@section('content')

@php
    $aboutCompanyInformation = $companyInformation ?? null;
    $aboutPhone = $aboutCompanyInformation?->phone;
    $aboutPhoneHref = $aboutPhone ? preg_replace('/[^\d+]/', '', $aboutPhone) : null;
@endphp

<!-- ==== help section start ==== -->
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
                            <img src="{{ asset('assets/images/help/thumb-lg.png') }}" alt="FLONY community empowerment">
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
<!-- ==== / help section end ==== -->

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

<!-- ==== faq section start ==== -->
<section class="faq">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 col-lg-8 col-xl-6">
                <div class="faq__content">
                    <div class="section__content" data-aos="fade-up" data-aos-duration="1000">
                        <span class="sub-title"><i class="icon-donation"></i>Our Objectives</span>
                        <h2 class="title-animation">Programmes That <span>Shape</span> Our Work</h2>
                    </div>
                    <div class="faq__content-inner cta" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
                        <div class="accordion" id="accordion">
                            <div class="accordion-item">
                                <h6 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        Entrepreneurship and self-employment
                                    </button>
                                </h6>
                                <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <p>FLONY trains and empowers women and youths to drive a new era of entrepreneurship development, growth and productivity, helping them gain employment or become self-employed agents of positive change.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h6 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        Poverty reduction and social cohesion
                                    </button>
                                </h6>
                                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <p>Entrepreneurial skills development is used as a tool for poverty reduction, conflict mitigation and the promotion of social cohesion across communities.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h6 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        Peace building and non-formal education
                                    </button>
                                </h6>
                                <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <p>The foundation engages in conflict training, mediation, reconciliation, dialogue, resilience skills, inter-religious harmony and non-formal education that fights stereotypes, ignorance and prejudice.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h6 class="accordion-header" id="headingFour">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                        Civic education and accountable communities
                                    </button>
                                </h6>
                                <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <p>FLONY promotes democratic processes, civic education, nonviolent conflict resolution, freedom of rights, good governance, social accountability and sustainable development that communities can continue.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4 col-xl-5 offset-xl-1">
                <div class="faq__thumb d-none d-lg-block">
                    <div class="faq__thumb-inner">
                        <div class="thumb-lg" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
                            <img src="{{ asset('assets/images/community/thumb.png') }}" alt="FLONY community objectives">
                        </div>
                        <div class="thumb-sm" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="300">
                            <img src="{{ asset('assets/images/difference/thumb-lg.png') }}" alt="FLONY empowerment objectives">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="shape d-none d-lg-block">
        <img src="{{ asset('assets/images/shape.png') }}" alt="Image">
    </div>
</section>
<!-- ==== / faq section end ==== -->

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

@endsection
