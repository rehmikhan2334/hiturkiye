@extends('layouts.app')

@section('title', $provider['name'])
@section('page', 'provider')

@section('content')
<section class="provider-hero">
    <div class="provider-hero__bg"><x-img :src="$provider['image']" :alt="$provider['name']" class="kenburns" /></div>
    <div class="page-hero__overlay"></div>
    <div class="container provider-hero__inner">
        <nav class="crumbs" data-aos="fade-down">
            <a href="{{ route('home') }}"><i class="ri-home-5-line"></i> {{ __('Home') }}</a><i class="ri-arrow-right-s-line"></i>
            <a href="{{ route('explore', ['category' => $provider['category']]) }}">{{ $category['name'] ?? '' }}</a><i class="ri-arrow-right-s-line"></i>
            <span>{{ $provider['name'] }}</span>
        </nav>
        <span class="badge badge--verified badge--lg" data-aos="fade-up"><i class="ri-shield-check-fill"></i> {{ __('Verified by HiTürkiye') }}</span>
        <h1 data-aos="fade-up" data-aos-delay="100">{{ $provider['name'] }}</h1>
        <div class="hero-facts" data-aos="fade-up" data-aos-delay="200">
            <span class="rating"><i class="ri-star-fill"></i> {{ number_format($provider['rating'], 1) }} ({{ __(':count reviews', ['count' => number_format($provider['reviews'])]) }})</span>
            <span><i class="{{ $category['icon'] ?? 'ri-store-line' }}"></i> {{ $category['name'] ?? '' }}</span>
            <span><i class="ri-map-pin-2-line"></i> {{ $city['name'] ?? '' }}</span>
            <span><i class="ri-money-dollar-circle-line"></i> {{ $provider['price'] }}</span>
        </div>
    </div>
</section>

<section class="section">
    <div class="container detail">
        <div class="detail__main">
            <div class="gallery" data-aos="fade-up">
                <div class="gallery__main"><x-img :src="$provider['image']" :alt="$provider['name']" /></div>
                @foreach (array_slice($city['gallery'] ?? [], 0, 2) as $g)
                    <div class="gallery__thumb"><x-img :src="$g" :alt="$provider['name'].' area'" /></div>
                @endforeach
            </div>

            <div class="block" data-aos="fade-up">
                <h2>{!! __('About :name', ['name' => '<em>'.e($provider['name']).'</em>']) !!}</h2>
                <p class="lead">{{ $provider['description'] }}</p>
                <div class="tags tags--lg">@foreach ($provider['tags'] as $t)<span><i class="ri-check-line"></i> {{ $t }}</span>@endforeach</div>
            </div>

            <div class="block info-grid" data-aos="fade-up">
                <div><i class="ri-time-line"></i><strong>{{ __('Opening hours') }}</strong><span>{{ $provider['hours'] }}</span></div>
                <div><i class="ri-translate-2"></i><strong>{{ __('Languages') }}</strong><span>{{ implode(', ', $provider['languages']) }}</span></div>
                <div><i class="ri-map-pin-line"></i><strong>{{ __('Address') }}</strong><span>{{ $provider['address'] }}</span></div>
                <div><i class="ri-phone-line"></i><strong>{{ __('Phone') }}</strong><span>{{ $provider['phone'] }}</span></div>
            </div>

            <div class="block" data-aos="fade-up">
                <h3>{{ __('Location') }}</h3>
                <div class="map">
                    <iframe src="https://maps.google.com/maps?q={{ urlencode($provider['name'].' '.($city['name'] ?? '').' Turkey') }}&z=13&output=embed" loading="lazy" title="Map"></iframe>
                </div>
            </div>

            <div class="block" data-aos="fade-up">
                <div class="review-summary">
                    <div class="review-summary__score"><strong>{{ number_format($provider['rating'], 1) }}</strong><div class="quote__stars"><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i></div><span>{{ __(':count Google reviews', ['count' => number_format($provider['reviews'])]) }}</span></div>
                    <div class="bars">
                        @foreach ([5 => 88, 4 => 8, 3 => 3, 2 => 1, 1 => 0] as $star => $pct)
                            <div class="bar"><span>{{ $star }} <i class="ri-star-fill"></i></span><div class="bar__track"><div class="bar__fill" style="--w: {{ $pct }}%"></div></div><small>{{ $pct }}%</small></div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <aside class="detail__side">
            <div class="side-card sticky" data-aos="fade-left">
                <h3>{{ __('Contact this provider') }}</h3>
                <p class="muted">{{ __('Free · Usually replies within 1 hour') }}</p>
                <form action="{{ route('contact.send') }}" method="POST" class="form">
                    @csrf
                    <input type="hidden" name="subject" value="Enquiry: {{ $provider['name'] }}">
                    <input type="text" name="name" placeholder="{{ __('Your name') }}" required>
                    <input type="email" name="email" placeholder="{{ __('Email address') }}" required>
                    <textarea name="message" rows="4" placeholder="{{ __('Hi, I would like to know more about…') }}" required></textarea>
                    <button type="submit" class="btn btn--primary btn--block"><i class="ri-send-plane-2-line"></i> {{ __('Send enquiry') }}</button>
                </form>
                <div class="side-actions">
                    <a href="tel:{{ preg_replace('/\s+/', '', $provider['phone']) }}" class="btn btn--ghost"><i class="ri-phone-line"></i> {{ __('Call') }}</a>
                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', $provider['phone']) }}" target="_blank" rel="noopener" class="btn btn--whatsapp"><i class="ri-whatsapp-line"></i> {{ __('WhatsApp') }}</a>
                </div>
            </div>
        </aside>
    </div>
</section>

<section class="section section--soft">
    <div class="container">
        <x-section-head :eyebrow="__('Similar')" :title="__('You might also <em>like</em>')" :link="route('explore')" />
        <div class="grid grid--3">
            @foreach ($similar->values() as $i => $p)<x-provider-card :p="$p" :delay="$i * 100" />@endforeach
        </div>
    </div>
</section>
@endsection
