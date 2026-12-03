@extends('layouts.app')

@section('title', $event['title'])
@section('page', 'event')

@php($d = \Carbon\Carbon::parse($event['date']))

@section('content')
<x-page-hero :title="$event['title']" :subtitle="$event['description']" :image="$event['image']" :eyebrow="$event['type']" crumb="Events">
    <div class="hero-facts" data-aos="fade-up" data-aos-delay="300">
        <span><i class="ri-calendar-2-line"></i> {{ $d->format('l, d F Y') }}</span>
        <span><i class="ri-map-pin-2-line"></i> {{ $event['venue'] }}, {{ $city['name'] ?? '' }}</span>
        <span><i class="ri-ticket-2-line"></i> {{ $event['price'] }}</span>
    </div>
</x-page-hero>

<section class="section">
    <div class="container detail">
        <div class="detail__main" data-aos="fade-up">
            <div class="countdown" data-countdown="{{ $d->toDateString() }}">
                <div><strong data-cd="d">00</strong><span>Days</span></div>
                <div><strong data-cd="h">00</strong><span>Hours</span></div>
                <div><strong data-cd="m">00</strong><span>Minutes</span></div>
                <div><strong data-cd="s">00</strong><span>Seconds</span></div>
            </div>
            <h2>About this <em>event</em></h2>
            <p class="lead">{{ $event['description'] }} Join thousands of locals and visitors for an unforgettable experience in {{ $city['name'] ?? 'Türkiye' }}.</p>
            <p>Gates open two hours before the main programme. Food stalls, family areas and accessible seating are available on site. We recommend booking transport and accommodation early as the city gets busy during the event.</p>
            <div class="detail__img"><x-img :src="$city['image'] ?? $event['image']" :alt="$city['name'] ?? $event['title']" /></div>
            <h3>Plan your visit</h3>
            <ul class="checklist">
                <li><i class="ri-checkbox-circle-fill"></i> Book a verified hotel near {{ $event['venue'] }}</li>
                <li><i class="ri-checkbox-circle-fill"></i> Reserve an airport transfer in advance</li>
                <li><i class="ri-checkbox-circle-fill"></i> Explore restaurants and tours in {{ $city['name'] ?? 'the city' }}</li>
            </ul>
        </div>
        <aside class="detail__side">
            <div class="side-card sticky" data-aos="fade-left">
                <span class="side-card__price">{{ $event['price'] }}</span>
                <ul class="side-list">
                    <li><i class="ri-calendar-event-line"></i> {{ $d->format('d M Y') }}</li>
                    <li><i class="ri-building-line"></i> {{ $event['venue'] }}</li>
                    <li><i class="ri-map-pin-line"></i> {{ $city['name'] ?? '' }}, Türkiye</li>
                    <li><i class="ri-price-tag-3-line"></i> {{ $event['type'] }}</li>
                </ul>
                <a href="{{ route('contact') }}" class="btn btn--primary btn--block"><i class="ri-ticket-2-line"></i> Get tickets info</a>
                @if ($city)
                    <a href="{{ route('cities.show', $city['slug']) }}" class="btn btn--ghost btn--block">Discover {{ $city['name'] }}</a>
                @endif
            </div>
        </aside>
    </div>
</section>

<section class="section section--soft">
    <div class="container">
        <x-section-head eyebrow="More events" title="You may also <em>like</em>" :link="route('events.index')" />
        <div class="grid grid--3">
            @foreach ($more->values() as $i => $e)<x-event-card :e="$e" :delay="$i * 100" />@endforeach
        </div>
    </div>
</section>
@endsection
