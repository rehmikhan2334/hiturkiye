<section class="cta-band">
    <div class="container cta-band__inner" data-aos="zoom-in">
        <div>
            <span class="eyebrow eyebrow--light">{{ __('For businesses') }}</span>
            <h2>{!! __('Grow with <em>HiTürkiye</em>') !!}</h2>
            <p>{{ __('Reach millions of visitors, patients and investors looking for trusted providers in Türkiye.') }}</p>
        </div>
        <div class="cta-band__actions">
            <a href="{{ route('register') }}" class="btn btn--light">{{ __('Get listed free') }} <i class="ri-arrow-right-line"></i></a>
            <a href="{{ route('contact') }}" class="btn btn--outline-light">{{ __('Talk to sales') }}</a>
        </div>
        <span class="cta-band__orb cta-band__orb--1"></span>
        <span class="cta-band__orb cta-band__orb--2"></span>
    </div>
</section>
<footer class="footer">
    <div class="container footer__grid">
        <div class="footer__brand">
            <a href="{{ route('home') }}" class="logo logo--light">
                <span class="logo__mark"><i class="ri-compass-3-fill"></i></span>
                <span class="logo__text">Hi<b>Türkiye</b></span>
            </a>
            <p>{{ __('Your guide to everything in Türkiye. We match visitors, residents and investors with verified providers in travel, health, living and investment.') }}</p>
            <div class="socials">
                <a href="#" aria-label="Instagram"><i class="ri-instagram-line"></i></a>
                <a href="#" aria-label="Facebook"><i class="ri-facebook-fill"></i></a>
                <a href="#" aria-label="X"><i class="ri-twitter-x-line"></i></a>
                <a href="#" aria-label="YouTube"><i class="ri-youtube-fill"></i></a>
                <a href="#" aria-label="LinkedIn"><i class="ri-linkedin-fill"></i></a>
            </div>
        </div>
        <div>
            <h4>{{ __('Platform') }}</h4>
            <a href="{{ route('explore') }}">{{ __('Explore') }}</a>
            <a href="{{ route('services') }}">{{ __('All services') }}</a>
            <a href="{{ route('cities.index') }}">{{ __('Cities') }}</a>
            <a href="{{ route('events.index') }}">{{ __('Events') }}</a>
            <a href="{{ route('offers') }}">{{ __('Live offers') }}</a>
        </div>
        <div>
            <h4>{{ __('Popular') }}</h4>
            <a href="{{ route('explore', ['category' => 'hotels']) }}">{{ __('Hotels & Stays') }}</a>
            <a href="{{ route('explore', ['category' => 'hospitals']) }}">{{ __('Hospitals & Clinics') }}</a>
            <a href="{{ route('explore', ['category' => 'hair-transplant']) }}">{{ __('Hair Transplant') }}</a>
            <a href="{{ route('explore', ['category' => 'real-estate']) }}">{{ __('Real Estate') }}</a>
            <a href="{{ route('explore', ['category' => 'legal']) }}">{{ __('Legal & Lawyers') }}</a>
        </div>
        <div>
            <h4>{{ __('Company') }}</h4>
            <a href="{{ route('about') }}">{{ __('About us') }}</a>
            <a href="{{ route('faq') }}">{{ __('FAQ') }}</a>
            <a href="{{ route('contact') }}">{{ __('Contact') }}</a>
            <a href="{{ route('login') }}">{{ __('My account') }}</a>
            <a href="{{ route('register') }}">{{ __('List your business') }}</a>
        </div>
        <div class="footer__news">
            <h4>{{ __('Get the Türkiye briefing') }}</h4>
            <p>{{ __('Monthly tips on travel, health, living and investment.') }}</p>
            <form action="{{ route('newsletter') }}" method="POST" class="mini-form">
                @csrf
                <input type="email" name="email" placeholder="{{ __('Your email') }}" required>
                <button type="submit" aria-label="{{ __('Subscribe') }}"><i class="ri-send-plane-fill"></i></button>
            </form>
        </div>
    </div>
    <div class="container footer__bottom">
        <p>© {{ date('Y') }} HiTürkiye. {{ __('All rights reserved.') }}</p>
        <div class="footer__langs">
            @foreach (config('locales.supported') as $code => $lang)
                <a href="{{ locale_url($code) }}" class="{{ $code === app()->getLocale() ? 'active' : '' }}" lang="{{ $code }}">{{ $lang['native'] }}</a>
            @endforeach
        </div>
    </div>
</footer>
