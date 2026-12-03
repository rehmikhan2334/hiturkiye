@extends('layouts.app')

@section('title', $activeCategory ? (\App\Support\SiteData::category($activeCategory)['name'] ?? __('Explore')) : __('Explore Türkiye'))
@section('page', 'explore')

@section('content')
<x-page-hero :title="__('Explore <em>verified</em> providers')" :subtitle="__('Search by need, category or city — every result is hand-checked by our team.')" :image="\App\Support\SiteData::img('1541432901042-2d8bd64b4a9b', 1800)" :crumb="__('Explore')">
    <form action="{{ route('explore') }}" method="GET" class="ai-search ai-search--compact" data-aos="fade-up" data-aos-delay="300">
        <i class="ri-search-2-line ai-search__icon"></i>
        <input type="text" name="q" value="{{ $q }}" placeholder="{{ __('e.g. Arabic-speaking dentist in Istanbul') }}">
        @if ($activeCategory)<input type="hidden" name="category" value="{{ $activeCategory }}">@endif
        @if ($activeCity)<input type="hidden" name="city" value="{{ $activeCity }}">@endif
        <button type="submit" class="btn btn--primary"><i class="ri-search-line"></i> <span>{{ __('Search') }}</span></button>
    </form>
</x-page-hero>

<section class="section">
    <div class="container explore">
        <aside class="filters" data-aos="fade-right">
            <div class="filters__box">
                <h4><i class="ri-apps-2-line"></i> {{ __('Categories') }}</h4>
                <a href="{{ route('explore', array_filter(['q' => $q, 'city' => $activeCity])) }}" class="{{ ! $activeCategory ? 'active' : '' }}"><i class="ri-layout-grid-line"></i> {{ __('All services') }}</a>
                @foreach ($categories as $cat)
                    <a href="{{ route('explore', array_filter(['q' => $q, 'city' => $activeCity, 'category' => $cat['slug']])) }}" class="{{ $activeCategory === $cat['slug'] ? 'active' : '' }}"><i class="{{ $cat['icon'] }}"></i> {{ $cat['name'] }}</a>
                @endforeach
            </div>
            <div class="filters__box">
                <h4><i class="ri-map-pin-line"></i> {{ __('Cities') }}</h4>
                <a href="{{ route('explore', array_filter(['q' => $q, 'category' => $activeCategory])) }}" class="{{ ! $activeCity ? 'active' : '' }}">{{ __('All cities') }}</a>
                @foreach ($cities as $c)
                    <a href="{{ route('explore', array_filter(['q' => $q, 'category' => $activeCategory, 'city' => $c['slug']])) }}" class="{{ $activeCity === $c['slug'] ? 'active' : '' }}">{{ $c['name'] }}</a>
                @endforeach
            </div>
        </aside>

        <div class="explore__results">
            <div class="results-bar" data-aos="fade-up">
                <p><strong>{{ $providers->count() }}</strong> {{ trans_choice('verified provider found|verified providers found', $providers->count()) }}
                    @if ($q) {{ __('for') }} “<em>{{ $q }}</em>”@endif
                </p>
                @if ($q || $activeCategory || $activeCity)
                    <a href="{{ route('explore') }}" class="clear"><i class="ri-close-circle-line"></i> {{ __('Clear filters') }}</a>
                @endif
            </div>

            @if ($providers->isEmpty())
                <div class="empty" data-aos="zoom-in">
                    <i class="ri-search-eye-line"></i>
                    <h3>{{ __('No exact matches yet') }}</h3>
                    <p>{{ __('Try a different keyword or browse all providers — our list is growing every day.') }}</p>
                    <a href="{{ route('explore') }}" class="btn btn--primary">{{ __('Browse all providers') }}</a>
                </div>
            @else
                <div class="grid grid--2">
                    @foreach ($providers as $i => $p)
                        <x-provider-card :p="$p" :delay="($i % 2) * 100" />
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
