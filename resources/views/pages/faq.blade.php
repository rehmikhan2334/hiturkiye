@extends('layouts.app')

@section('title', 'FAQ')
@section('page', 'faq')

@section('content')
<x-page-hero title="Frequently asked <em>questions</em>" subtitle="Everything you need to know about using HiTürkiye." :image="\App\Support\SiteData::img('1544735716-392fe2489ffa', 1800)" crumb="FAQ" />

<section class="section">
    <div class="container faq-wrap">
        <div class="accordion">
            @foreach ($faqs as $i => $f)
                <div class="acc {{ $i === 0 ? 'is-open' : '' }}" data-aos="fade-up" data-aos-delay="{{ $i * 60 }}">
                    <button type="button" class="acc__head">{{ $f['q'] }} <i class="ri-add-line"></i></button>
                    <div class="acc__body"><p>{{ $f['a'] }}</p></div>
                </div>
            @endforeach
        </div>
        <aside class="side-card" data-aos="fade-left">
            <span class="side-card__icon"><i class="ri-customer-service-2-line"></i></span>
            <h3>Still have questions?</h3>
            <p class="muted">Our support team is available 24/7 in English, Arabic and Turkish.</p>
            <a href="{{ route('contact') }}" class="btn btn--primary btn--block">Contact support</a>
        </aside>
    </div>
</section>
@endsection
