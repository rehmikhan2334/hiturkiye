@props(['eyebrow' => null, 'title', 'text' => null, 'center' => false, 'link' => null, 'linkText' => null])
<div class="section-head {{ $center ? 'section-head--center' : '' }}">
    <div data-aos="fade-up">
        @if ($eyebrow)<span class="eyebrow">{{ $eyebrow }}</span>@endif
        <h2>{!! $title !!}</h2>
        @if ($text)<p>{{ $text }}</p>@endif
    </div>
    @if ($link)
        <a href="{{ $link }}" class="btn btn--ghost" data-aos="fade-left">{{ $linkText ?? __('View all') }} <i class="ri-arrow-right-up-line"></i></a>
    @endif
</div>
