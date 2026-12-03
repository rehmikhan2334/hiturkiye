@extends('layouts.app')

@section('title', 'Cities')
@section('page', 'cities')

@section('content')
<x-page-hero title="Explore <em>cities</em> of Türkiye" subtitle="Pick a destination to see top providers, events and local tips." :image="\App\Support\SiteData::img('1570939274717-7eda259b50ed', 1800)" crumb="Cities" eyebrow="81 provinces · 8 featured" />

<section class="section">
    <div class="container">
        <div class="city-grid">
            @foreach ($cities as $i => $c)
                <x-city-card :c="$c" :delay="($i % 4) * 80" />
            @endforeach
        </div>
    </div>
</section>
@endsection
