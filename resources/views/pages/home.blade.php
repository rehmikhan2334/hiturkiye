@extends('layouts.app')

@section('title', 'Your Guide to Everything in Türkiye')
@section('page', 'home')

@section('content')
{{-- ================= HERO ================= --}}
<section class="hero">
    <div class="hero__slides">
        @foreach ($cities->take(4) as $i => $c)
            <div class="hero__slide {{ $i === 0 ? 'is-active' : '' }}">
                <x-img :src="$c['image']" :alt="$c['name']" loading="eager" />
            </div>
        @endforeach
    </div>
    <div class="hero__overlay"></div>
    <span class="blob blob--1"></span><span class="blob blob--2"></span>

    <div class="container hero__inner">
        <div class="hero__content">
            <span class="pill" data-aos="fade-down"><span class="pill__dot"></span> Türkiye's #1 verified services platform</span>
            <h1 data-aos="fade-up" data-aos-delay="100">
                How can we help you in Türkiye
                <span class="rotator" id="rotator"><span>today?</span></span>
            </h1>
            <p class="hero__lead" data-aos="fade-up" data-aos-delay="200">Hotels, tours, clinics, lawyers, restaurants and real estate — matched to you from 12,000+ verified providers.</p>

            <form action="{{ route('explore') }}" method="GET" class="ai-search" data-aos="fade-up" data-aos-delay="300">
                <i class="ri-sparkling-2-fill ai-search__icon"></i>
                <input type="text" name="q" id="heroSearch" autocomplete="off" placeholder="Ask in your own words…">
                <select name="city" aria-label="City">
                    <option value="">All cities</option>
                    @foreach ($cities as $c)<option value="{{ $c['slug'] }}">{{ $c['name'] }}</option>@endforeach
                </select>
                <button type="submit" class="btn btn--primary"><i class="ri-search-line"></i> <span>Search</span></button>
            </form>

            <div class="hero__chips" data-aos="fade-up" data-aos-delay="400">
                <span>Popular:</span>
                @foreach ($categories->take(5) as $cat)
                    <a href="{{ route('explore', ['category' => $cat['slug']]) }}"><i class="{{ $cat['icon'] }}"></i> {{ $cat['name'] }}</a>
                @endforeach
            </div>
        </div>

        <div class="hero__float">
            <div class="float-card float-card--a" data-aos="fade-left" data-aos-delay="500">
                <i class="ri-shield-check-fill"></i>
                <div><strong>100% Verified</strong><small>Licensed & reviewed</small></div>
            </div>
            <div class="float-card float-card--b" data-aos="fade-left" data-aos-delay="700">
                <div class="avatars">
                    @foreach ($testimonials as $t)<x-img :src="$t['avatar']" :alt="$t['name']" />@endforeach
                </div>
                <div><strong>2M+ travellers</strong><small><i class="ri-star-fill"></i> 4.9 average rating</small></div>
            </div>
        </div>
    </div>

    <div class="hero__dots" id="heroDots">
        @foreach ($cities->take(4) as $i => $c)
            <button type="button" class="{{ $i === 0 ? 'is-active' : '' }}" data-i="{{ $i }}"><span>{{ $c['name'] }}</span></button>
        @endforeach
    </div>
    <a href="#services" class="hero__scroll" aria-label="Scroll"><span></span></a>
</section>

{{-- ================= MARQUEE ================= --}}
<div class="marquee">
    <div class="marquee__track">
        @for ($k = 0; $k < 2; $k++)
            @foreach ($categories as $cat)
                <span><i class="{{ $cat['icon'] }}"></i> {{ $cat['name'] }}</span><span class="marquee__star">✦</span>
            @endforeach
        @endfor
    </div>
</div>

{{-- ================= SERVICES ================= --}}
<section class="section" id="services">
    <div class="container">
        <x-section-head eyebrow="What do you need?" title="Every service, <em>one trusted place</em>" text="Choose a category and get a shortlist of verified providers in seconds." :link="route('services')" link-text="Explore all services" />
        <div class="service-grid">
            @foreach ($categories as $i => $cat)
                <a href="{{ route('explore', ['category' => $cat['slug']]) }}" class="service-card" data-aos="fade-up" data-aos-delay="{{ ($i % 4) * 80 }}">
                    <x-img :src="$cat['image']" :alt="$cat['name']" />
                    <div class="service-card__shade"></div>
                    <span class="service-card__icon"><i class="{{ $cat['icon'] }}"></i></span>
                    <div class="service-card__info">
                        <h3>{{ $cat['name'] }}</h3>
                        <p>{{ $cat['desc'] }}</p>
                        <span>{{ number_format($cat['count']) }}+ providers <i class="ri-arrow-right-line"></i></span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= DESTINATIONS ================= --}}
<section class="section section--soft">
    <div class="container">
        <x-section-head eyebrow="Destinations" title="Discover <em>Türkiye's</em> cities" text="From Istanbul's skyline to the green highlands of the Black Sea." :link="route('cities.index')" />
        <div class="bento">
            @foreach ($cities->take(6) as $i => $c)
                <x-city-card :c="$c" :delay="$i * 80" :size="$i === 0 ? 'city-card--xl' : ($i === 3 ? 'city-card--wide' : '')" />
            @endforeach
        </div>
    </div>
</section>

{{-- ================= HOW IT WORKS ================= --}}
<section class="section">
    <div class="container">
        <x-section-head eyebrow="How it works" title="Türkiye, <em>made simple.</em>" text="Tell us what you need in your own words — we do the searching, checking and matching." center />
        <div class="steps">
            @foreach ([
                ['ri-chat-smile-3-line', 'Describe your need', 'Type anything: “a halal family hotel in Trabzon” or “Arabic-speaking dentist in Antalya”.'],
                ['ri-filter-3-line', 'Get a smart shortlist', 'We match you with verified providers ranked by reviews, language and location.'],
                ['ri-hand-heart-line', 'Connect with confidence', 'Call, message or request a quote directly — no hidden fees, no middlemen.'],
            ] as $i => $s)
                <div class="step" data-aos="fade-up" data-aos-delay="{{ $i * 150 }}">
                    <span class="step__num">0{{ $i + 1 }}</span>
                    <span class="step__icon"><i class="{{ $s[0] }}"></i></span>
                    <h3>{{ $s[1] }}</h3>
                    <p>{{ $s[2] }}</p>
                </div>
            @endforeach
        </div>

        <div class="prompts" data-aos="fade-up">
            <p class="prompts__label"><i class="ri-sparkling-2-fill"></i> Try asking…</p>
            <div class="prompts__list">
                @foreach (['Family trip to Trabzon with kids for 5 days', 'Arabic-speaking dentist in Istanbul', 'Buy an apartment for investment in Antalya', 'Romantic weekend in Cappadocia'] as $prompt)
                    <a href="{{ route('explore', ['q' => $prompt]) }}">“{{ $prompt }}” <i class="ri-arrow-right-up-line"></i></a>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ================= PROVIDERS ================= --}}
<section class="section section--soft">
    <div class="container">
        <x-section-head eyebrow="Top rated" title="Verified <em>providers</em>" text="Hand-checked businesses with real reviews from real customers." :link="route('explore')" />
        <div class="grid grid--3">
            @foreach ($providers as $i => $p)
                <x-provider-card :p="$p" :delay="($i % 3) * 100" />
            @endforeach
        </div>
    </div>
</section>

{{-- ================= STATS ================= --}}
<section class="stats">
    <x-img :src="\App\Support\SiteData::img('1527838832700-5059252407fa', 1800)" alt="Istanbul skyline" class="stats__bg parallax" />
    <div class="stats__overlay"></div>
    <div class="container stats__grid">
        @foreach ([[12000, '+', 'Verified providers'], [81, '', 'Provinces covered'], [2, 'M+', 'Happy visitors'], [6, '', 'Languages supported']] as $i => $s)
            <div class="stat" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
                <strong><span class="counter" data-target="{{ $s[0] }}">0</span>{{ $s[1] }}</strong>
                <span>{{ $s[2] }}</span>
            </div>
        @endforeach
    </div>
</section>

{{-- ================= INTERESTS ================= --}}
<section class="section">
    <div class="container">
        <x-section-head eyebrow="Explore by interest" title="What moves <em>you?</em>" center />
        <div class="interests">
            @foreach ($interests as $i => $it)
                <a href="{{ route('explore', ['q' => $it['name']]) }}" class="interest" data-aos="flip-left" data-aos-delay="{{ $i * 60 }}">
                    <div class="interest__img"><x-img :src="$it['image']" :alt="$it['name']" /></div>
                    <span><i class="{{ $it['icon'] }}"></i> {{ $it['name'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= EVENTS ================= --}}
<section class="section section--dark">
    <div class="container">
        <x-section-head eyebrow="What's on" title="Upcoming <em>events</em>" text="Festivals, concerts and expos happening across Türkiye." :link="route('events.index')" />
        <div class="grid grid--3">
            @foreach ($events as $i => $e)
                <x-event-card :e="$e" :delay="$i * 100" />
            @endforeach
        </div>
    </div>
</section>

{{-- ================= TESTIMONIALS ================= --}}
<section class="section">
    <div class="container">
        <x-section-head eyebrow="Testimonials" title="Loved by <em>travellers & expats</em>" center />
        <div class="swiper testimonials" data-aos="fade-up">
            <div class="swiper-wrapper">
                @foreach (array_merge($testimonials, $testimonials) as $t)
                    <div class="swiper-slide">
                        <figure class="quote">
                            <i class="ri-double-quotes-l quote__mark"></i>
                            <div class="quote__stars"><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i></div>
                            <blockquote>{{ $t['text'] }}</blockquote>
                            <figcaption>
                                <x-img :src="$t['avatar']" :alt="$t['name']" />
                                <div><strong>{{ $t['name'] }}</strong><span>{{ $t['from'] }}</span></div>
                            </figcaption>
                        </figure>
                    </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

{{-- ================= NEWSLETTER ================= --}}
<section class="section section--tight">
    <div class="container">
        <div class="newsletter" data-aos="fade-up">
            <div class="newsletter__img"><x-img :src="\App\Support\SiteData::img('1541432901042-2d8bd64b4a9b', 1000)" alt="Istanbul" /></div>
            <div class="newsletter__body">
                <span class="eyebrow">Newsletter</span>
                <h2>Get the <em>Türkiye briefing</em></h2>
                <p>Pick your topics and receive the best tips, offers and news once a month.</p>
                <form action="{{ route('newsletter') }}" method="POST">
                    @csrf
                    <div class="chips" data-chips>
                        @foreach (['Travel', 'Health', 'Living', 'Investment'] as $i => $topic)
                            <label class="chip {{ $i === 0 ? 'is-on' : '' }}"><input type="checkbox" name="topics[]" value="{{ $topic }}" {{ $i === 0 ? 'checked' : '' }}> {{ $topic }}</label>
                        @endforeach
                    </div>
                    <div class="mini-form mini-form--lg">
                        <input type="email" name="email" placeholder="Enter your email address" required>
                        <button type="submit" class="btn btn--primary">Subscribe <i class="ri-send-plane-fill"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
