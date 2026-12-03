@extends('layouts.app')

@section('title', 'Sign In')
@section('page', 'auth')
@section('headerClass', 'header--solid')

@section('content')
<section class="auth">
    <div class="auth__media">
        <x-img :src="\App\Support\SiteData::img('1524231757912-21f4fe3a7200', 1200)" alt="Istanbul" class="kenburns" />
        <div class="auth__quote" data-aos="fade-up">
            <h2>Welcome back to <em>Türkiye</em></h2>
            <p>Save favourites, track enquiries and get personal recommendations.</p>
        </div>
    </div>
    <div class="auth__panel">
        <form class="form auth__form" onsubmit="event.preventDefault(); alert('Demo only — authentication will be connected in the next phase.');" data-aos="fade-up">
            <a href="{{ route('home') }}" class="logo"><span class="logo__mark"><i class="ri-compass-3-fill"></i></span><span class="logo__text">Hi<b>Türkiye</b></span></a>
            <h1>Sign in</h1>
            <p class="muted">New here? <a href="{{ route('register') }}">Create an account</a></p>
            <div class="social-login">
                <button type="button" class="btn btn--ghost"><i class="ri-google-fill"></i> Google</button>
                <button type="button" class="btn btn--ghost"><i class="ri-apple-fill"></i> Apple</button>
            </div>
            <div class="divider"><span>or with email</span></div>
            <label>Email<input type="email" placeholder="you@email.com" required></label>
            <label>Password<input type="password" placeholder="••••••••" required></label>
            <div class="form__between"><label class="check"><input type="checkbox"> Remember me</label><a href="#">Forgot password?</a></div>
            <button type="submit" class="btn btn--primary btn--block">Sign in <i class="ri-arrow-right-line"></i></button>
        </form>
    </div>
</section>
@endsection
