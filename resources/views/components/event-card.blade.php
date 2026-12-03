@props(['e', 'delay' => 0])
@php($d = \Carbon\Carbon::parse($e['date']))
<article class="card event-card tilt" data-aos="fade-up" data-aos-delay="{{ $delay }}" data-type="{{ $e['type'] }}">
    <a href="{{ route('events.show', $e['slug']) }}" class="card__media">
        <x-img :src="$e['image']" :alt="$e['title']" />
        <div class="date-chip"><strong>{{ $d->format('d') }}</strong><span>{{ $d->translatedFormat('M') }}</span></div>
        <span class="badge badge--type">{{ $e['type'] }}</span>
    </a>
    <div class="card__body">
        <p class="card__loc"><i class="ri-map-pin-2-line"></i> {{ $e['venue'] }}, {{ \App\Support\SiteData::city($e['city'])['name'] ?? '' }}</p>
        <h3><a href="{{ route('events.show', $e['slug']) }}">{{ $e['title'] }}</a></h3>
        <p class="card__text">{{ $e['description'] }}</p>
        <div class="card__foot">
            <span class="price">{{ $e['price'] }}</span>
            <a href="{{ route('events.show', $e['slug']) }}" class="card__link">{{ __('Details') }} <i class="ri-arrow-right-line"></i></a>
        </div>
    </div>
</article>
