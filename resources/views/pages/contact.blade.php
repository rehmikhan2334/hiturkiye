@extends('layouts.app')

@section('title', __('Contact Us'))
@section('page', 'contact')

@section('content')
<x-page-hero :title="__('Let\'s <em>talk</em>')" :subtitle="__('Questions, partnerships or help finding a provider — we\'re here for you.')" :image="\App\Support\SiteData::img('1541432901042-2d8bd64b4a9b', 1800)" :crumb="__('Contact')" />

<section class="section">
    <div class="container contact">
        <div class="contact__info" data-aos="fade-right">
            <span class="eyebrow">{{ __('Get in touch') }}</span>
            <h2>{!! __('We usually reply <em>within 24 hours</em>') !!}</h2>
            <div class="contact__items">
                <div><span><i class="ri-mail-send-line"></i></span><div><strong>{{ __('Email') }}</strong><a href="mailto:hello@hiturkiye.com">hello@hiturkiye.com</a></div></div>
                <div><span><i class="ri-whatsapp-line"></i></span><div><strong>{{ __('WhatsApp') }}</strong><a href="#">+90 500 000 00 00</a></div></div>
                <div><span><i class="ri-map-pin-2-line"></i></span><div><strong>{{ __('Office') }}</strong><p>{{ __('Maslak, Sarıyer, Istanbul, Türkiye') }}</p></div></div>
                <div><span><i class="ri-time-line"></i></span><div><strong>{{ __('Support hours') }}</strong><p>{{ __('24/7 · 6 languages') }}</p></div></div>
            </div>
        </div>

        <form action="{{ route('contact.send') }}" method="POST" class="form form--card" data-aos="fade-left">
            @csrf
            <h3>{{ __('Send us a message') }}</h3>
            <div class="form__row">
                <label>{{ __('Full name') }}<input type="text" name="name" value="{{ old('name') }}" placeholder="{{ __('John Doe') }}" required></label>
                <label>{{ __('Email') }}<input type="email" name="email" value="{{ old('email') }}" placeholder="{{ __('you@email.com') }}" required></label>
            </div>
            <label>{{ __('Subject') }}
                <select name="subject" required>
                    <option value="General question">{{ __('General question') }}</option>
                    <option value="Find a provider">{{ __('Help me find a provider') }}</option>
                    <option value="List my business">{{ __('List my business') }}</option>
                    <option value="Partnership">{{ __('Partnership') }}</option>
                </select>
            </label>
            <label>{{ __('Message') }}<textarea name="message" rows="5" placeholder="{{ __('How can we help you?') }}" required>{{ old('message') }}</textarea></label>
            @if ($errors->any())
                <div class="alert"><i class="ri-error-warning-line"></i> {{ $errors->first() }}</div>
            @endif
            <button type="submit" class="btn btn--primary btn--block"><i class="ri-send-plane-2-line"></i> {{ __('Send message') }}</button>
        </form>
    </div>
    <div class="container" data-aos="fade-up">
        <div class="map map--wide"><iframe src="https://maps.google.com/maps?q=Maslak%20Istanbul&z=13&output=embed" loading="lazy" title="Office map"></iframe></div>
    </div>
</section>
@endsection
