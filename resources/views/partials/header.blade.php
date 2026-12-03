@php
    $nav = [
        ['route' => 'home', 'label' => __('Home'), 'match' => 'home'],
        ['route' => 'explore', 'label' => __('Explore'), 'match' => 'explore'],
        ['route' => 'services', 'label' => __('Services'), 'match' => 'services'],
        ['route' => 'cities.index', 'label' => __('Cities'), 'match' => 'cities.*'],
        ['route' => 'events.index', 'label' => __('Events'), 'match' => 'events.*'],
        ['route' => 'offers', 'label' => __('Live offers'), 'match' => 'offers'],
        ['route' => 'about', 'label' => __('About'), 'match' => 'about'],
        ['route' => 'contact', 'label' => __('Contact'), 'match' => 'contact'],
    ];
    $locales = config('locales.supported');
    $current = app()->getLocale();
@endphp
<header class="header @yield('headerClass')" id="top">
    <div class="topbar">
        <div class="container topbar__inner">
            <p><i class="ri-shield-check-line"></i> {{ __('12,000+ verified providers across 81 provinces') }}</p>
            <div class="topbar__right">
                <a href="{{ route('faq') }}"><i class="ri-question-line"></i> {{ __('Help') }}</a>
                <div class="lang" data-lang>
                    <button type="button" class="lang__btn" aria-label="{{ __('Language') }}">
                        <span class="lang__flag">{{ $locales[$current]['flag'] }}</span> {{ $locales[$current]['native'] }} <i class="ri-arrow-down-s-line"></i>
                    </button>
                    <ul class="lang__menu">
                        @foreach ($locales as $code => $lang)
                            <li>
                                <a href="{{ locale_url($code) }}" class="{{ $code === $current ? 'active' : '' }}" hreflang="{{ $code }}" lang="{{ $code }}">
                                    <span class="lang__flag">{{ $lang['flag'] }}</span> {{ $lang['native'] }}
                                    @if ($code === $current)<i class="ri-check-line"></i>@endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="navbar" id="navbar">
        <div class="container navbar__inner">
            <a href="{{ route('home') }}" class="logo">
                <span class="logo__mark"><i class="ri-compass-3-fill"></i></span>
                <span class="logo__text">Hi<b>Türkiye</b></span>
            </a>
            <nav class="menu" id="menu">
                @foreach ($nav as $item)
                    <a href="{{ route($item['route']) }}" class="{{ request()->routeIs($item['match']) ? 'active' : '' }}">{{ $item['label'] }}</a>
                @endforeach
                <div class="menu__langs">
                    @foreach ($locales as $code => $lang)
                        <a href="{{ locale_url($code) }}" class="{{ $code === $current ? 'active' : '' }}" lang="{{ $code }}">{{ $lang['flag'] }} {{ $lang['native'] }}</a>
                    @endforeach
                </div>
                <div class="menu__mobile-cta">
                    <a href="{{ route('login') }}" class="btn btn--ghost">{{ __('Sign in') }}</a>
                    <a href="{{ route('register') }}" class="btn btn--primary">{{ __('List your business') }}</a>
                </div>
            </nav>
            <div class="navbar__actions">
                <a href="{{ route('login') }}" class="icon-btn" aria-label="{{ __('My account') }}"><i class="ri-user-3-line"></i></a>
                <a href="{{ route('register') }}" class="btn btn--primary btn--sm hide-sm"><i class="ri-store-3-line"></i> {{ __('List your business') }}</a>
                <button type="button" class="burger" id="burger" aria-label="{{ __('Menu') }}"><span></span><span></span><span></span></button>
            </div>
        </div>
    </div>
</header>
<div class="nav-backdrop" id="navBackdrop"></div>
