@extends('layouts.app')

@section('title', 'Live Offers')
@section('page', 'offers')

@section('content')
<x-page-hero title="Live <em>offers</em>" subtitle="Exclusive deals from verified providers — limited time only." :image="\App\Support\SiteData::img('1571896349842-33c89424de2d', 1800)" crumb="Live offers">
    <span class="live-pill" data-aos="fade-up" data-aos-delay="300"><span class="pill__dot"></span> {{ $offers->count() }} offers live right now</span>
</x-page-hero>

<section class="section">
    <div class="container">
        <div class="grid grid--3">
            @foreach ($offers as $i => $o)
                @php($p = $o['providerData'])
                <article class="card offer-card tilt" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 100 }}">
                    <div class="card__media">
                        <x-img :src="$o['image']" :alt="$o['title']" />
                        <span class="offer-card__off">-{{ $o['discount'] }}%</span>
                    </div>
                    <div class="card__body">
                        <p class="card__loc"><i class="ri-store-2-line"></i> {{ $p['name'] }} · {{ \App\Support\SiteData::city($p['city'])['name'] ?? '' }}</p>
                        <h3>{{ $o['title'] }}</h3>
                        <div class="offer-card__price"><del>{{ $o['old'] }}</del> <strong>{{ $o['new'] }}</strong></div>
                        <div class="offer-card__timer" data-countdown="{{ $o['ends'] }}" data-compact>
                            <i class="ri-timer-flash-line"></i> Ends in <b data-cd="d">0</b>d <b data-cd="h">0</b>h <b data-cd="m">0</b>m
                        </div>
                        <a href="{{ route('providers.show', $p['slug']) }}" class="btn btn--primary btn--block">Claim offer <i class="ri-arrow-right-line"></i></a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
