<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Your Guide to Everything in Türkiye') | HiTürkiye</title>
    <meta name="description" content="@yield('description', 'HiTürkiye connects you with verified hotels, tours, clinics, lawyers, restaurants and real-estate agents across Türkiye.')">
    <meta name="theme-color" content="#0d142a">
    <link rel="icon" href="data:image/png;base64,iVBORw0KGgo=">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,700;1,9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}?v=1.0" rel="stylesheet">
    @stack('styles')
</head>
<body class="page-@yield('page', 'default')">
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

    <a href="#top" class="to-top" id="toTop" aria-label="Back to top"><i class="ri-arrow-up-line"></i></a>

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}?v=1.0"></script>
    @stack('scripts')
</body>
</html>
