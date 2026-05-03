@extends('layouts.app')

@section('title', 'Flony Foundation | Women and Youth Empowerment in Nigeria')

@section('content')

@php
    $companyInformation = $companyInformation ?? null;
    $address = $companyInformation?->address ?: 'Flony Foundation, Nigeria';
    $mapUrl = $companyInformation?->map_url;
    $phone = $companyInformation?->phone;
    $secondaryPhone = $companyInformation?->secondary_phone;
    $email = $companyInformation?->email ?: 'info@flonyfoundation.org';
    $secondaryEmail = $companyInformation?->secondary_email;
    $telephoneHref = static fn (?string $value): string => $value ? preg_replace('/[^\d+]/', '', $value) : '';
    $socialLinks = array_filter([
        ['url' => $companyInformation?->facebook_url, 'label' => 'facebook', 'icon' => 'fa-facebook-f'],
        ['url' => $companyInformation?->instagram_url, 'label' => 'instagram', 'icon' => 'fa-instagram'],
        ['url' => $companyInformation?->twitter_url, 'label' => 'twitter', 'icon' => 'fa-twitter'],
        ['url' => $companyInformation?->linkedin_url, 'label' => 'linkedin', 'icon' => 'fa-linkedin-in'],
        ['url' => $companyInformation?->youtube_url, 'label' => 'youtube', 'icon' => 'fa-youtube'],
    ], fn (array $link): bool => filled($link['url']));
@endphp

<section class="contact-main volunteer">
    <div class="container">
        <div class="row gutter-40">
            <div class="col-12 col-xl-6">
                <div class="contact__content">
                    <div class="section__content" data-aos="fade-up" data-aos-duration="1000">
                        <span class="sub-title"><i class="icon-donation"></i> Get In Touch</span>
                        <h2 class="title-animation">Contact Us</h2>
                        <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium
                            doloremque laudantium, totam rem aperiam, eaque inventore
                        </p>
                    </div>
                    <div class="contact-main__inner cta">
                        <div class="contact-main__single">
                            <div class="thumb">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div class="content">
                                <h6>Location</h6>
                                <p>
                                    @if ($mapUrl)
                                        <a href="{{ $mapUrl }}" target="_blank">{!! nl2br(e($address)) !!}</a>
                                    @else
                                        {!! nl2br(e($address)) !!}
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="contact-main__single">
                            <div class="thumb">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div class="content">
                                <h6>Phone</h6>
                                @if ($phone)
                                    <p><a href="tel:{{ $telephoneHref($phone) }}">{{ $phone }}</a></p>
                                @endif
                                @if ($secondaryPhone)
                                    <p><a href="tel:{{ $telephoneHref($secondaryPhone) }}">{{ $secondaryPhone }}</a></p>
                                @endif
                                @unless ($phone || $secondaryPhone)
                                    <p>Phone number will be added soon.</p>
                                @endunless
                            </div>
                        </div>
                        <div class="contact-main__single">
                            <div class="thumb">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div class="content">
                                <h6>Email</h6>
                                @if ($email)
                                    <p><a href="mailto:{{ $email }}">{{ $email }}</a></p>
                                @endif
                                @if ($secondaryEmail)
                                    <p><a href="mailto:{{ $secondaryEmail }}">{{ $secondaryEmail }}</a></p>
                                @endif
                            </div>
                        </div>
                        <div class="contact-main__single">
                            <div class="thumb">
                                <i class="fa-solid fa-share-nodes"></i>
                            </div>
                            <div class="content">
                                <h6>Social</h6>
                                @if ($socialLinks)
                                    <div class="social">
                                        @foreach ($socialLinks as $link)
                                            <a href="{{ $link['url'] }}" target="_blank"
                                                aria-label="share us on {{ $link['label'] }}" title="{{ $link['label'] }}">
                                                <i class="fa-brands {{ $link['icon'] }}"></i>
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <p>Social links will be added soon.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="contact-main__thumb cta">
                        <img src="https://charifund.template.wowtheme7.com/assets/images/contact-thumb.png" alt="Image">
                    </div>
                </div>
            </div>
            <div class="col-12 col-xl-6">
                <div class="contact__form volunteer__form checkout__form" data-aos="fade-up" data-aos-duration="1000"
                    data-aos-delay="100">
                    <div class="volunteer__form-content">
                        <h4 class="title-animation">Fill Up The Form</h4>
                        <p>Your email address will not be published. Required fields are marked *</p>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            Please check the form and try again.
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="post" class="cta">
                        @csrf
                        <div class="input-single">
                            <input type="text" name="full_name" id="fullName" placeholder="Enter Name"
                                value="{{ old('full_name') }}" required>
                            <i class="fa-solid fa-user"></i>
                        </div>
                        @error('full_name')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                        <div class="input-single">
                            <input type="email" name="email" id="cEmail" placeholder="Enter Email"
                                value="{{ old('email') }}" required>
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        @error('email')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                        <div class="input-single">
                            <input type="text" name="phone_number" id="phoneNumber" placeholder="Phone Number"
                                value="{{ old('phone_number') }}"
                                required>
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        @error('phone_number')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                        <div class="input-single alter-input">
                            <textarea name="message" id="contactMessage" placeholder="Your Message..." required>{{ old('message') }}</textarea>
                            <i class="fa-solid fa-comments"></i>
                        </div>
                        @error('message')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                        <div class="form-cta">
                            <button type="submit" aria-label="submit message" title="submit message"
                                class="btn--primary">Send Message <i class="fa-solid fa-arrow-right"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
