/* =========================================================
   HiTürkiye — Interactions & animations
   ========================================================= */
(function () {
    'use strict';

    const $ = (s, c = document) => c.querySelector(s);
    const $$ = (s, c = document) => Array.from(c.querySelectorAll(s));

    /* ---------- Preloader ---------- */
    const hidePreloader = () => {
        const p = $('#preloader');
        if (p) p.classList.add('is-done');
    };
    window.addEventListener('load', () => setTimeout(hidePreloader, 350));
    setTimeout(hidePreloader, 3000); // safety

    /* ---------- AOS ---------- */
    if (window.AOS) {
        AOS.init({ duration: 900, easing: 'ease-out-cubic', once: true, offset: 60 });
    }

    /* ---------- Header / progress / to-top ---------- */
    const header = $('.header');
    const progress = $('#scrollProgress');
    const toTop = $('#toTop');
    const parallax = $$('.parallax');

    const onScroll = () => {
        const y = window.scrollY;
        header && header.classList.toggle('is-scrolled', y > 60);
        toTop && toTop.classList.toggle('is-visible', y > 600);
        if (progress) {
            const h = document.documentElement.scrollHeight - window.innerHeight;
            progress.style.width = (h > 0 ? (y / h) * 100 : 0) + '%';
        }
        parallax.forEach((el) => {
            const r = el.parentElement.getBoundingClientRect();
            if (r.bottom > 0 && r.top < window.innerHeight) {
                el.style.transform = `translateY(${r.top * -0.15}px)`;
            }
        });
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    toTop && toTop.addEventListener('click', (e) => {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    /* ---------- Mobile menu ---------- */
    const burger = $('#burger');
    const menu = $('#menu');
    const backdrop = $('#navBackdrop');
    const toggleMenu = (force) => {
        const open = typeof force === 'boolean' ? force : !menu.classList.contains('is-open');
        menu.classList.toggle('is-open', open);
        burger.classList.toggle('is-open', open);
        document.body.classList.toggle('nav-open', open);
        document.body.style.overflow = open ? 'hidden' : '';
    };
    if (burger && menu) {
        burger.addEventListener('click', () => toggleMenu());
        backdrop && backdrop.addEventListener('click', () => toggleMenu(false));
        $$('a', menu).forEach((a) => a.addEventListener('click', () => toggleMenu(false)));
        window.addEventListener('resize', () => window.innerWidth > 1080 && toggleMenu(false));
    }

    /* ---------- Language dropdown (click for touch devices) ---------- */
    const lang = $('[data-lang]');
    if (lang) {
        $('.lang__btn', lang).addEventListener('click', (e) => { e.stopPropagation(); lang.classList.toggle('is-open'); });
        document.addEventListener('click', () => lang.classList.remove('is-open'));
    }

    /* ---------- Hero slideshow ---------- */
    const slides = $$('.hero__slide');
    const dots = $$('#heroDots button');
    if (slides.length > 1) {
        let current = 0;
        let timer;
        const go = (i) => {
            slides[current].classList.remove('is-active');
            dots[current] && dots[current].classList.remove('is-active');
            current = (i + slides.length) % slides.length;
            slides[current].classList.add('is-active');
            if (dots[current]) {
                dots[current].classList.remove('is-active');
                void dots[current].offsetWidth; // restart animation
                dots[current].classList.add('is-active');
            }
        };
        const start = () => { clearInterval(timer); timer = setInterval(() => go(current + 1), 6000); };
        dots.forEach((d, i) => d.addEventListener('click', () => { go(i); start(); }));
        start();
    }

    /* ---------- Rotating word ---------- */
    const rotator = $('#rotator');
    if (rotator && rotator.dataset.words) {
        let words = ['today?'];
        try { words = JSON.parse(rotator.dataset.words || '[]'); } catch (e) { /* keep default */ }
        let w = 0;
        setInterval(() => {
            w = (w + 1) % words.length;
            rotator.innerHTML = `<span>${words[w]}</span>`;
        }, 2600);
    }

    /* ---------- Typing placeholder ---------- */
    const heroSearch = $('#heroSearch');
    if (heroSearch) {
        let phrases = [];
        try { phrases = JSON.parse(heroSearch.dataset.phrases || '[]'); } catch (e) { /* none */ }
        if (!phrases.length) phrases = [heroSearch.getAttribute('placeholder') || ''];
        let p = 0, c = 0, deleting = false;
        const tick = () => {
            if (document.activeElement === heroSearch || heroSearch.value) { setTimeout(tick, 800); return; }
            const text = phrases[p];
            c += deleting ? -1 : 1;
            heroSearch.setAttribute('placeholder', text.slice(0, c));
            let delay = deleting ? 30 : 60;
            if (!deleting && c === text.length) { deleting = true; delay = 1800; }
            else if (deleting && c === 0) { deleting = false; p = (p + 1) % phrases.length; delay = 400; }
            setTimeout(tick, delay);
        };
        setTimeout(tick, 1200);
    }

    /* ---------- Counters ---------- */
    const counters = $$('.counter');
    if (counters.length && 'IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = +el.dataset.target;
                const dur = 1800;
                const t0 = performance.now();
                const step = (now) => {
                    const k = Math.min((now - t0) / dur, 1);
                    const eased = 1 - Math.pow(1 - k, 3);
                    el.textContent = Math.floor(target * eased).toLocaleString('en-US');
                    if (k < 1) requestAnimationFrame(step);
                };
                requestAnimationFrame(step);
                io.unobserve(el);
            });
        }, { threshold: 0.5 });
        counters.forEach((c) => io.observe(c));
    }

    /* ---------- Rating bars ---------- */
    const bars = $$('.bar__fill');
    if (bars.length && 'IntersectionObserver' in window) {
        const bo = new IntersectionObserver((entries) => {
            entries.forEach((e) => { if (e.isIntersecting) { e.target.classList.add('is-in'); bo.unobserve(e.target); } });
        }, { threshold: 0.3 });
        bars.forEach((b) => bo.observe(b));
    }

    /* ---------- 3D tilt cards (desktop only) ---------- */
    if (window.matchMedia('(hover: hover) and (min-width: 1081px)').matches) {
        $$('.tilt').forEach((card) => {
            card.addEventListener('mousemove', (e) => {
                const r = card.getBoundingClientRect();
                const x = (e.clientX - r.left) / r.width - 0.5;
                const y = (e.clientY - r.top) / r.height - 0.5;
                card.style.transform = `perspective(900px) rotateX(${y * -6}deg) rotateY(${x * 6}deg) translateY(-6px)`;
            });
            card.addEventListener('mouseleave', () => { card.style.transform = ''; });
        });
    }

    /* ---------- Testimonials slider ---------- */
    if (window.Swiper && $('.testimonials')) {
        new Swiper('.testimonials', {
            dir: document.documentElement.dir === 'rtl' ? 'rtl' : 'ltr',
            slidesPerView: 1,
            spaceBetween: 24,
            loop: true,
            speed: 800,
            autoplay: { delay: 4500, disableOnInteraction: false },
            pagination: { el: '.swiper-pagination', clickable: true },
            breakpoints: { 760: { slidesPerView: 2 }, 1080: { slidesPerView: 3 } },
        });
    }

    /* ---------- Chips / segmented toggles ---------- */
    $$('[data-chips] .chip').forEach((chip) => {
        const input = $('input', chip);
        input.addEventListener('change', () => chip.classList.toggle('is-on', input.checked));
    });
    $$('[data-seg]').forEach((seg) => {
        $$('label', seg).forEach((label) => {
            $('input', label).addEventListener('change', () => {
                $$('label', seg).forEach((l) => l.classList.remove('is-on'));
                label.classList.add('is-on');
            });
        });
    });

    /* ---------- Event filter tabs ---------- */
    const tabs = $('[data-filter-tabs]');
    const grid = $('[data-filter-grid]');
    if (tabs && grid) {
        $$('button', tabs).forEach((btn) => {
            btn.addEventListener('click', () => {
                $$('button', tabs).forEach((b) => b.classList.remove('is-active'));
                btn.classList.add('is-active');
                const f = btn.dataset.filter;
                $$('.card', grid).forEach((card, i) => {
                    const show = f === 'all' || card.dataset.type === f;
                    card.classList.toggle('is-hidden', !show);
                    if (show && card.animate) {
                        card.animate([{ opacity: 0, transform: 'translateY(24px) scale(.97)' }, { opacity: 1, transform: 'none' }],
                            { duration: 500, delay: i * 60, easing: 'cubic-bezier(.22,1,.36,1)', fill: 'backwards' });
                    }
                });
            });
        });
    }

    /* ---------- FAQ accordion ---------- */
    $$('.acc__head').forEach((head) => {
        head.addEventListener('click', () => {
            const item = head.parentElement;
            const open = item.classList.contains('is-open');
            $$('.acc', item.parentElement).forEach((a) => a.classList.remove('is-open'));
            if (!open) item.classList.add('is-open');
        });
    });

    /* ---------- Countdowns ---------- */
    $$('[data-countdown]').forEach((el) => {
        const end = new Date(el.dataset.countdown + 'T23:59:59').getTime();
        const pad = (n) => (el.hasAttribute('data-compact') ? String(n) : String(n).padStart(2, '0'));
        const set = (k, v) => { const t = $(`[data-cd="${k}"]`, el); if (t) t.textContent = pad(v); };
        const update = () => {
            let diff = Math.max(0, end - Date.now()) / 1000;
            const d = Math.floor(diff / 86400); diff -= d * 86400;
            const h = Math.floor(diff / 3600); diff -= h * 3600;
            const m = Math.floor(diff / 60);
            const s = Math.floor(diff - m * 60);
            set('d', d); set('h', h); set('m', m); set('s', s);
        };
        update();
        setInterval(update, 1000);
    });

    /* ---------- Magnetic primary buttons ---------- */
    if (window.matchMedia('(hover: hover)').matches) {
        $$('.btn--primary').forEach((btn) => {
            btn.addEventListener('mousemove', (e) => {
                const r = btn.getBoundingClientRect();
                btn.style.transform = `translate(${(e.clientX - r.left - r.width / 2) * 0.15}px, ${(e.clientY - r.top - r.height / 2) * 0.25 - 3}px)`;
            });
            btn.addEventListener('mouseleave', () => { btn.style.transform = ''; });
        });
    }
})();
