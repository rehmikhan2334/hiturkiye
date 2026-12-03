@props(['c', 'delay' => 0, 'size' => ''])
<a href="{{ route('cities.show', $c['slug']) }}" class="city-card {{ $size }}" data-aos="zoom-in" data-aos-delay="{{ $delay }}">
    <x-img :src="$c['image']" :alt="$c['name']" />
    <div class="city-card__shade"></div>
    <div class="city-card__info">
        <span class="city-card__region">{{ $c['region'] }}</span>
        <h3>{{ $c['name'] }}</h3>
        <p>{{ $c['tagline'] }}</p>
        <span class="city-card__count"><i class="ri-store-2-line"></i> {{ __(':count providers', ['count' => number_format($c['providers'])]) }}</span>
    </div>
    <span class="city-card__arrow"><i class="ri-arrow-right-up-line"></i></span>
</a>
