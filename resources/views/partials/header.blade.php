@php
    $nav = [
        ['route' => 'home', 'label' => 'Home', 'match' => 'home'],
        ['route' => 'explore', 'label' => 'Explore', 'match' => 'explore'],
        ['route' => 'services', 'label' => 'Services', 'match' => 'services'],
        ['route' => 'cities.index', 'label' => 'Cities', 'match' => 'cities.*'],
        ['route' => 'events.index', 'label' => 'Events', 'match' => 'events.*'],
        ['route' => 'offers', 'label' => 'Live offers', 'match' => 'offers'],
        ['route' => 'about', 'label' => 'About', 'match' => 'about'],
        ['route' => 'contact', 'label' => 'Contact', 'match' => 'contact'],
    ];
@endphp
<header class="header @yield('headerClass')" id="top">
    <div class="topbar">
        <div class="container topbar__inner">
            <p><i class="ri-shield-check-line"></i> 12,000+ verified providers across 81 provinces</p>
            <div class="topbar__right">
                <a href="{{ route('faq') }}"><i class="ri-question-line"></i> Help</a>
                <div class="lang">
                    <button type="button" class="lang__btn"><i class="ri-global-line"></i> EN <i class="ri-arrow-down-s-line"></i></button>
                    <ul class="lang__menu">
                        <li><a href="#">English</a></li><li><a href="#">العربية</a></li><li><a href="#">Türkçe</a></li>
                        <li><a href="#">Français</a></li><li><a href="#">Español</a></li><li><a href="#">Русский</a></li>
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
                <div class="menu__mobile-cta">
                    <a href="{{ route('login') }}" class="btn btn--ghost">Sign in</a>
                    <a href="{{ route('register') }}" class="btn btn--primary">List your business</a>
                </div>
            </nav>
            <div class="navbar__actions">
                <a href="{{ route('login') }}" class="icon-btn" aria-label="My account"><i class="ri-user-3-line"></i></a>
                <a href="{{ route('register') }}" class="btn btn--primary btn--sm hide-sm"><i class="ri-store-3-line"></i> List your business</a>
                <button type="button" class="burger" id="burger" aria-label="Menu"><span></span><span></span><span></span></button>
            </div>
        </div>
    </div>
</header>
<div class="nav-backdrop" id="navBackdrop"></div>
