@extends('layouts.app')

@section('title', 'Page not found')
@section('page', 'error')

@section('content')
<section class="error-page">
    <x-img :src="\App\Support\SiteData::img('1570939274717-7eda259b50ed', 1800)" alt="Cappadocia" class="error-page__bg kenburns" />
    <div class="page-hero__overlay"></div>
    <div class="container error-page__inner" data-aos="zoom-in">
        <strong>404</strong>
        <h1>Looks like you <em>drifted away</em></h1>
        <p>The page you're looking for doesn't exist. Let's get you back on track.</p>
        <div class="error-page__actions">
            <a href="{{ route('home') }}" class="btn btn--light"><i class="ri-home-5-line"></i> Back home</a>
            <a href="{{ route('explore') }}" class="btn btn--outline-light">Explore providers</a>
        </div>
    </div>
</section>
@endsection
