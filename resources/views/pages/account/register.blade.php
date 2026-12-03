@extends('layouts.app')

@section('title', __('Create Account'))
@section('page', 'auth')
@section('headerClass', 'header--solid')

@section('content')
<section class="auth">
    <div class="auth__media">
        <x-img :src="\App\Support\SiteData::img('1570939274717-7eda259b50ed', 1200)" :alt="__('Cappadocia')" class="kenburns" />
        <div class="auth__quote" data-aos="fade-up">
            <h2>{!! __('Join <em>12,000+</em> verified businesses') !!}</h2>
            <p>{{ __('List your business for free and reach visitors from all over the world.') }}</p>
        </div>
    </div>
    <div class="auth__panel">
        <form class="form auth__form" onsubmit="event.preventDefault(); alert('Demo only — registration will be connected in the next phase.');" data-aos="fade-up">
            <a href="{{ route('home') }}" class="logo"><span class="logo__mark"><i class="ri-compass-3-fill"></i></span><span class="logo__text">Hi<b>Türkiye</b></span></a>
            <h1>{{ __('Create account') }}</h1>
            <p class="muted">{{ __('Already registered?') }} <a href="{{ route('login') }}">{{ __('Sign in') }}</a></p>
            <div class="seg" data-seg>
                <label class="is-on"><input type="radio" name="type" value="visitor" checked> <i class="ri-user-3-line"></i> {{ __('Visitor') }}</label>
                <label><input type="radio" name="type" value="business"> <i class="ri-store-3-line"></i> {{ __('Business') }}</label>
            </div>
            <div class="form__row">
                <label>{{ __('First name') }}<input type="text" placeholder="{{ __('John') }}" required></label>
                <label>{{ __('Last name') }}<input type="text" placeholder="{{ __('Doe') }}" required></label>
            </div>
            <label>{{ __('Email') }}<input type="email" placeholder="{{ __('you@email.com') }}" required></label>
            <label>{{ __('Password') }}<input type="password" placeholder="{{ __('Min. 8 characters') }}" required></label>
            <label class="check"><input type="checkbox" required> {{ __('I agree to the Terms & Privacy Policy') }}</label>
            <button type="submit" class="btn btn--primary btn--block">{{ __('Create account') }} <i class="ri-arrow-right-line"></i></button>
        </form>
    </div>
</section>
@endsection
