@props(['p', 'delay' => 0])
@php($cat = \App\Support\SiteData::category($p['category']))
@php($city = \App\Support\SiteData::city($p['city']))
<article class="card provider-card tilt" data-aos="fade-up" data-aos-delay="{{ $delay }}">
    <a href="{{ route('providers.show', $p['slug']) }}" class="card__media">
        <x-img :src="$p['image']" :alt="$p['name']" />
        <span class="badge badge--verified"><i class="ri-shield-check-fill"></i> {{ __('Verified') }}</span>
        <span class="badge badge--price">{{ $p['price'] }}</span>
    </a>
    <div class="card__body">
        <div class="card__meta">
            <span><i class="{{ $cat['icon'] ?? 'ri-store-2-line' }}"></i> {{ $cat['name'] ?? '' }}</span>
            <span class="rating"><i class="ri-star-fill"></i> {{ number_format($p['rating'], 1) }} <small>({{ number_format($p['reviews']) }})</small></span>
        </div>
        <h3><a href="{{ route('providers.show', $p['slug']) }}">{{ $p['name'] }}</a></h3>
        <p class="card__loc"><i class="ri-map-pin-2-line"></i> {{ $city['name'] ?? ucfirst($p['city']) }}, {{ __('Türkiye') }}</p>
        <div class="tags">
            @foreach (array_slice($p['tags'], 0, 3) as $tag)<span>{{ $tag }}</span>@endforeach
        </div>
        <a href="{{ route('providers.show', $p['slug']) }}" class="card__link">{{ __('View profile') }} <i class="ri-arrow-right-line"></i></a>
    </div>
</article>
