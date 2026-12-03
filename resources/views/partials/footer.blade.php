<section class="cta-band">
    <div class="container cta-band__inner" data-aos="zoom-in">
        <div>
            <span class="eyebrow eyebrow--light">For businesses</span>
            <h2>Grow with <em>HiTürkiye</em></h2>
            <p>Reach millions of visitors, patients and investors looking for trusted providers in Türkiye.</p>
        </div>
        <div class="cta-band__actions">
            <a href="{{ route('register') }}" class="btn btn--light">Get listed free <i class="ri-arrow-right-line"></i></a>
            <a href="{{ route('contact') }}" class="btn btn--outline-light">Talk to sales</a>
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
            <p>Your guide to everything in Türkiye. We match visitors, residents and investors with verified providers in travel, health, living and investment.</p>
            <div class="socials">
                <a href="#" aria-label="Instagram"><i class="ri-instagram-line"></i></a>
                <a href="#" aria-label="Facebook"><i class="ri-facebook-fill"></i></a>
                <a href="#" aria-label="X"><i class="ri-twitter-x-line"></i></a>
                <a href="#" aria-label="YouTube"><i class="ri-youtube-fill"></i></a>
                <a href="#" aria-label="LinkedIn"><i class="ri-linkedin-fill"></i></a>
            </div>
        </div>
        <div>
            <h4>Platform</h4>
            <a href="{{ route('explore') }}">Explore</a>
            <a href="{{ route('services') }}">All services</a>
            <a href="{{ route('cities.index') }}">Cities</a>
            <a href="{{ route('events.index') }}">Events</a>
            <a href="{{ route('offers') }}">Live offers</a>
        </div>
        <div>
            <h4>Popular</h4>
            <a href="{{ route('explore', ['category' => 'hotels']) }}">Hotels & Stays</a>
            <a href="{{ route('explore', ['category' => 'hospitals']) }}">Hospitals & Clinics</a>
            <a href="{{ route('explore', ['category' => 'hair-transplant']) }}">Hair Transplant</a>
            <a href="{{ route('explore', ['category' => 'real-estate']) }}">Real Estate</a>
            <a href="{{ route('explore', ['category' => 'legal']) }}">Legal & Lawyers</a>
        </div>
        <div>
            <h4>Company</h4>
            <a href="{{ route('about') }}">About us</a>
            <a href="{{ route('faq') }}">FAQ</a>
            <a href="{{ route('contact') }}">Contact</a>
            <a href="{{ route('login') }}">My account</a>
            <a href="{{ route('register') }}">List your business</a>
        </div>
        <div class="footer__news">
            <h4>Get the Türkiye briefing</h4>
            <p>Monthly tips on travel, health, living and investment.</p>
            <form action="{{ route('newsletter') }}" method="POST" class="mini-form">
                @csrf
                <input type="email" name="email" placeholder="Your email" required>
                <button type="submit" aria-label="Subscribe"><i class="ri-send-plane-fill"></i></button>
            </form>
        </div>
    </div>
    <div class="container footer__bottom">
        <p>© {{ date('Y') }} HiTürkiye. All rights reserved.</p>
        <div class="footer__langs">
            <a href="#">English</a><a href="#">العربية</a><a href="#">Türkçe</a><a href="#">Français</a><a href="#">Español</a><a href="#">Русский</a>
        </div>
    </div>
</footer>
