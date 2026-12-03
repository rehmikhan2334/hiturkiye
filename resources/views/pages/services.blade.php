@extends('layouts.app')

@section('title', __('All Services'))
@section('page', 'services')

@section('content')
<x-page-hero :title="__('All <em>services</em> in one place')" :subtitle="__('Travel, health, living and investment — find the right verified provider for every need.')" :image="\App\Support\SiteData::img('1469854523086-cc02fe5d8800', 1800)" :crumb="__('Services')" :eyebrow="__('8 categories · 12,000+ providers')" />

<section class="section">
    <div class="container">
        <div class="service-list">
            @foreach ($categories as $i => $cat)
                <a href="{{ route('explore', ['category' => $cat['slug']]) }}" class="service-row" data-aos="fade-up" data-aos-delay="{{ ($i % 2) * 100 }}">
                    <div class="service-row__img"><x-img :src="$cat['image']" :alt="$cat['name']" /></div>
                    <div class="service-row__body">
                        <span class="service-row__icon"><i class="{{ $cat['icon'] }}"></i></span>
                        <h3>{{ $cat['name'] }}</h3>
                        <p>{{ $cat['desc'] }}</p>
                        <div class="service-row__foot">
                            <span><i class="ri-shield-check-line"></i> {{ __(':count+ verified', ['count' => number_format($cat['count'])]) }}</span>
                            <span class="card__link">{{ __('Browse') }} <i class="ri-arrow-right-line"></i></span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section section--soft">
    <div class="container">
        <x-section-head :eyebrow="__('Why HiTürkiye')" :title="__('A platform you can <em>trust</em>')" center />
        <div class="features">
            @foreach ([
                ['ri-shield-check-line', 'Verified only', 'Licence, address and reviews checked before any provider goes live.'],
                ['ri-translate-2', '6 languages', 'Search and talk to providers in English, Arabic, Turkish and more.'],
                ['ri-price-tag-3-line', 'No hidden fees', 'Contact providers directly. Free for visitors, always.'],
                ['ri-customer-service-2-line', '24/7 support', 'Our team is one message away whenever you need help.'],
            ] as $i => $f)
                <div class="feature" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
                    <span><i class="{{ $f[0] }}"></i></span>
                    <h3>{{ __($f[1]) }}</h3>
                    <p>{{ __($f[2]) }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
