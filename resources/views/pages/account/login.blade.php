@extends('layouts.app')

@section('title', __('Sign In'))
@section('page', 'auth')
@section('headerClass', 'header--solid')

@section('content')
<section class="auth">
    <div class="auth__media">
        <x-img :src="\App\Support\SiteData::img('1524231757912-21f4fe3a7200', 1200)" :alt="__('Istanbul')" class="kenburns" />
        <div class="auth__quote" data-aos="fade-up">
            <h2>{!! __('Welcome back to <em>Türkiye</em>') !!}</h2>
            <p>{{ __('Save favourites, track enquiries and get personal recommendations.') }}</p>
        </div>
    </div>
    <div class="auth__panel">
        <form class="form auth__form" onsubmit="event.preventDefault(); alert('Demo only — authentication will be connected in the next phase.');" data-aos="fade-up">
            <a href="{{ route('home') }}" class="logo"><span class="logo__mark"><i class="ri-compass-3-fill"></i></span><span class="logo__text">Hi<b>Türkiye</b></span></a>
            <h1>{{ __('Sign in') }}</h1>
            <p class="muted">{{ __('New here?') }} <a href="{{ route('register') }}">{{ __('Create an account') }}</a></p>
            <div class="social-login">
                <button type="button" class="btn btn--ghost"><i class="ri-google-fill"></i> {{ __('Google') }}</button>
                <button type="button" class="btn btn--ghost"><i class="ri-apple-fill"></i> {{ __('Apple') }}</button>
            </div>
            <div class="divider"><span>{{ __('or with email') }}</span></div>
            <label>{{ __('Email') }}<input type="email" placeholder="{{ __('you@email.com') }}" required></label>
            <label>{{ __('Password') }}<input type="password" placeholder="••••••••" required></label>
            <div class="form__between"><label class="check"><input type="checkbox"> {{ __('Remember me') }}</label><a href="#">{{ __('Forgot password?') }}</a></div>
            <button type="submit" class="btn btn--primary btn--block">{{ __('Sign in') }} <i class="ri-arrow-right-line"></i></button>
        </form>
    </div>
</section>
@endsection
