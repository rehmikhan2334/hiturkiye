<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ locale_dir() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('Your Guide to Everything in Türkiye')) | HiTürkiye</title>
    <meta name="description" content="@yield('description', __('HiTürkiye connects you with verified hotels, tours, clinics, lawyers, restaurants and real-estate agents across Türkiye.'))">
    @foreach (config('locales.supported') as $code => $lang)
        <link rel="alternate" hreflang="{{ $code }}" href="{{ locale_url($code) }}">
    @endforeach
    <meta name="theme-color" content="#0d142a">
    <link rel="icon" href="data:image/png;base64,iVBORw0KGgo=">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,700;1,9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
    <link href="/css/app.css?v=1.2" rel="stylesheet">
    @stack('styles')
</head>
<body class="page-@yield('page', 'default') lang-{{ app()->getLocale() }}">
    <div class="preloader" id="preloader">
        <div class="preloader__logo">Hi<span>Türkiye</span></div>
        <div class="preloader__bar"><span></span></div>
    </div>
    <div class="scroll-progress" id="scrollProgress"></div>

    @include('partials.header')

    <main>
        @if (session('success'))
            <div class="toast" id="toast"><i class="ri-checkbox-circle-fill"></i> {{ session('success') }}</div>
        @endif
        @yield('content')
    </main>

    @include('partials.footer')

    <a href="#top" class="to-top" id="toTop" aria-label="{{ __('Back to top') }}"><i class="ri-arrow-up-line"></i></a>

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="/js/app.js?v=1.2"></script>
    @stack('scripts')
</body>
</html>
