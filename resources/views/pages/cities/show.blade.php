@extends('layouts.app')

@section('title', $city['name'].' — '.$city['tagline'])
@section('page', 'city')

@section('content')
<x-page-hero :title="$city['name']" :subtitle="$city['tagline']" :image="$city['image']" :eyebrow="$city['region'].' region'">
    <div class="hero-facts" data-aos="fade-up" data-aos-delay="300">
        <span><i class="ri-store-2-line"></i> {{ __(':count providers', ['count' => number_format($city['providers'])]) }}</span>
        <span><i class="ri-sun-line"></i> {{ __('Best time') }}: {{ $city['best_time'] }}</span>
        <span><i class="ri-plane-line"></i> {{ $city['airport'] }}</span>
    </div>
</x-page-hero>

<section class="section">
    <div class="container about-city">
        <div data-aos="fade-right">
            <span class="eyebrow">{{ __('About :name', ['name' => $city['name']]) }}</span>
            <h2>{!! __('Why visit :name?', ['name' => '<em>'.e($city['name']).'</em>']) !!}</h2>
            <p class="lead">{{ $city['description'] }}</p>
            <ul class="checklist">
                @foreach ($city['highlights'] as $h)<li><i class="ri-checkbox-circle-fill"></i> {{ $h }}</li>@endforeach
            </ul>
            <a href="{{ route('explore', ['city' => $city['slug']]) }}" class="btn btn--primary">{{ __('Find providers in :name', ['name' => $city['name']]) }} <i class="ri-arrow-right-line"></i></a>
        </div>
        <div class="mosaic" data-aos="fade-left">
            @foreach ($city['gallery'] as $g)
                <div class="mosaic__item"><x-img :src="$g" :alt="$city['name'].' '.$loop->iteration" /></div>
            @endforeach
        </div>
    </div>
</section>

<section class="section section--soft">
    <div class="container">
        <x-section-head :eyebrow="__('Local favourites')" :title="__('Top providers in :name', ['name' => '<em>'.e($city['name']).'</em>'])" :link="route('explore', ['city' => $city['slug']])" />
        @if ($providers->isEmpty())
            <div class="empty"><i class="ri-store-2-line"></i><h3>{{ __('Providers coming soon') }}</h3><p>{{ __('We\'re verifying businesses in :name right now.', ['name' => $city['name']]) }}</p></div>
        @else
            <div class="grid grid--3">
                @foreach ($providers->take(6) as $i => $p)<x-provider-card :p="$p" :delay="($i % 3) * 100" />@endforeach
            </div>
        @endif
    </div>
</section>

@if ($events->isNotEmpty())
<section class="section">
    <div class="container">
        <x-section-head :eyebrow="__('What\'s on')" :title="__('Events in :name', ['name' => '<em>'.e($city['name']).'</em>'])" :link="route('events.index')" />
        <div class="grid grid--3">
            @foreach ($events as $i => $e)<x-event-card :e="$e" :delay="$i * 100" />@endforeach
        </div>
    </div>
</section>
@endif

<section class="section section--soft">
    <div class="container">
        <x-section-head :eyebrow="__('Keep exploring')" :title="__('Other <em>destinations</em>')" :link="route('cities.index')" />
        <div class="grid grid--3">
            @foreach ($otherCities->values() as $i => $c)<x-city-card :c="$c" :delay="$i * 100" />@endforeach
        </div>
    </div>
</section>
@endsection
