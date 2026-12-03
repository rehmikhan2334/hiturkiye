@props(['title', 'subtitle' => null, 'image', 'eyebrow' => null, 'crumb' => null])
<section class="page-hero">
    <div class="page-hero__bg">
        <x-img :src="$image" :alt="strip_tags($title)" class="kenburns" />
    </div>
    <div class="page-hero__overlay"></div>
    <div class="container page-hero__inner">
        <nav class="crumbs" data-aos="fade-down">
            <a href="{{ route('home') }}"><i class="ri-home-5-line"></i> {{ __('Home') }}</a>
            <i class="ri-arrow-right-s-line"></i>
            <span>{{ $crumb ?? strip_tags($title) }}</span>
        </nav>
        @if ($eyebrow)
            <span class="eyebrow eyebrow--light" data-aos="fade-up">{{ $eyebrow }}</span>
        @endif
        <h1 data-aos="fade-up" data-aos-delay="100">{!! $title !!}</h1>
        @if ($subtitle)
            <p data-aos="fade-up" data-aos-delay="200">{{ $subtitle }}</p>
        @endif
        {{ $slot }}
    </div>
    <div class="page-hero__wave"></div>
</section>
