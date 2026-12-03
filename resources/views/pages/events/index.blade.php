@extends('layouts.app')

@section('title', __('Events in Türkiye'))
@section('page', 'events')

@section('content')
<x-page-hero :title="__('Events & <em>festivals</em>')" :subtitle="__('Concerts, food festivals, expos and cultural celebrations across Türkiye.')" :image="\App\Support\SiteData::img('1501281668745-f7f57925c3b4', 1800)" :crumb="__('Events')" :eyebrow="__('Updated weekly')" />

<section class="section">
    <div class="container">
        <div class="tabs" data-filter-tabs data-aos="fade-up">
            <button type="button" class="is-active" data-filter="all">{{ __('All events') }}</button>
            @foreach ($types as $t)<button type="button" data-filter="{{ $t }}">{{ $t }}</button>@endforeach
        </div>
        <div class="grid grid--3" data-filter-grid>
            @foreach ($events as $i => $e)<x-event-card :e="$e" :delay="($i % 3) * 100" />@endforeach
        </div>
    </div>
</section>
@endsection
