@extends('layouts.app')

@section('title', __('About Us'))
@section('page', 'about')

@section('content')
<x-page-hero :title="__('We make Türkiye <em>simple</em>')" :subtitle="__('A national platform connecting people with verified businesses across Türkiye.')" :image="\App\Support\SiteData::img('1527838832700-5059252407fa', 1800)" :crumb="__('About us')" :eyebrow="__('Our story')" />

<section class="section">
    <div class="container split">
        <div class="split__media" data-aos="fade-right">
            <div class="split__img split__img--a"><x-img :src="\App\Support\SiteData::img('1524231757912-21f4fe3a7200', 900)" :alt="__('Istanbul mosque')" /></div>
            <div class="split__img split__img--b"><x-img :src="\App\Support\SiteData::img('1570939274717-7eda259b50ed', 700)" :alt="__('Cappadocia balloons')" /></div>
            <div class="split__badge"><strong><span class="counter" data-target="10">0</span>+</strong><span>{!! __('years of local<br>expertise') !!}</span></div>
        </div>
        <div data-aos="fade-left">
            <span class="eyebrow">{{ __('Who we are') }}</span>
            <h2>{!! __('Your trusted <em>local friend</em> in Türkiye') !!}</h2>
            <p class="lead">{{ __('HiTürkiye was born from a simple idea: finding a good hotel, doctor, lawyer or restaurant in a new country shouldn\'t feel like a gamble.') }}</p>
            <p>{{ __('Our team visits, verifies and reviews businesses in every corner of the country. We bring them together on one multilingual platform so visitors, expats and investors can make confident decisions — in their own language.') }}</p>
            <ul class="checklist">
                <li><i class="ri-checkbox-circle-fill"></i> {{ __('Every provider checked for licence, address and reviews') }}</li>
                <li><i class="ri-checkbox-circle-fill"></i> {{ __('Available in 6 languages including Arabic') }}</li>
                <li><i class="ri-checkbox-circle-fill"></i> {{ __('Free for visitors — always') }}</li>
            </ul>
            <a href="{{ route('contact') }}" class="btn btn--primary">{{ __('Get in touch') }} <i class="ri-arrow-right-line"></i></a>
        </div>
    </div>
</section>

<section class="section section--soft">
    <div class="container">
        <x-section-head :eyebrow="__('Our values')" :title="__('What we <em>stand for</em>')" center />
        <div class="features">
            @foreach ([
                ['ri-shield-star-line', 'Trust first', 'We only list businesses we would recommend to our own families.'],
                ['ri-eye-line', 'Transparency', 'Real reviews, clear prices and no paid rankings.'],
                ['ri-earth-line', 'Open to all', 'Built for visitors from every country and every language.'],
                ['ri-plant-line', 'Local impact', 'We help small Turkish businesses reach the world.'],
            ] as $i => $f)
                <div class="feature" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}"><span><i class="{{ $f[0] }}"></i></span><h3>{{ __($f[1]) }}</h3><p>{{ __($f[2]) }}</p></div>
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <x-section-head :eyebrow="__('Testimonials')" :title="__('What people <em>say</em>')" center />
        <div class="grid grid--3">
            @foreach ($testimonials as $i => $t)
                <figure class="quote" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
                    <i class="ri-double-quotes-l quote__mark"></i>
                    <blockquote>{{ $t['text'] }}</blockquote>
                    <figcaption><x-img :src="$t['avatar']" :alt="$t['name']" /><div><strong>{{ $t['name'] }}</strong><span>{{ $t['from'] }}</span></div></figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endsection
