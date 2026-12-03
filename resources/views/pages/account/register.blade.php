@extends('layouts.app')

@section('title', 'Create Account')
@section('page', 'auth')
@section('headerClass', 'header--solid')

@section('content')
<section class="auth">
    <div class="auth__media">
        <x-img :src="\App\Support\SiteData::img('1570939274717-7eda259b50ed', 1200)" alt="Cappadocia" class="kenburns" />
        <div class="auth__quote" data-aos="fade-up">
            <h2>Join <em>12,000+</em> verified businesses</h2>
            <p>List your business for free and reach visitors from all over the world.</p>
        </div>
    </div>
    <div class="auth__panel">
        <form class="form auth__form" onsubmit="event.preventDefault(); alert('Demo only — registration will be connected in the next phase.');" data-aos="fade-up">
            <a href="{{ route('home') }}" class="logo"><span class="logo__mark"><i class="ri-compass-3-fill"></i></span><span class="logo__text">Hi<b>Türkiye</b></span></a>
            <h1>Create account</h1>
            <p class="muted">Already registered? <a href="{{ route('login') }}">Sign in</a></p>
            <div class="seg" data-seg>
                <label class="is-on"><input type="radio" name="type" value="visitor" checked> <i class="ri-user-3-line"></i> Visitor</label>
                <label><input type="radio" name="type" value="business"> <i class="ri-store-3-line"></i> Business</label>
            </div>
            <div class="form__row">
                <label>First name<input type="text" placeholder="John" required></label>
                <label>Last name<input type="text" placeholder="Doe" required></label>
            </div>
            <label>Email<input type="email" placeholder="you@email.com" required></label>
            <label>Password<input type="password" placeholder="Min. 8 characters" required></label>
            <label class="check"><input type="checkbox" required> I agree to the Terms & Privacy Policy</label>
            <button type="submit" class="btn btn--primary btn--block">Create account <i class="ri-arrow-right-line"></i></button>
        </form>
    </div>
</section>
@endsection
