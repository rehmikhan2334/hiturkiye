# HiTürkiye — Laravel Website (Demo)

A modern, animated, fully responsive redesign of **hiturkiye.com**, "Your Guide to Everything in Türkiye", built with Laravel.

## Features
- **Multi-language: English, Türkçe, العربية.** Arabic switches the whole site to right-to-left (RTL) with the Cairo font
- Every page has its own route, route name and page title
- Modern UI: hero slideshow with Ken Burns effect, rotating headline, typing search placeholder, AOS scroll animations, 3D tilt cards, counters, marquee, Swiper testimonials, countdowns, accordion FAQ, animated mobile menu
- Live images from Unsplash, with an automatic fallback if an image fails to load (no SVG images)
- Remix Icon font icons, Google Fonts (Plus Jakarta Sans and Fraunces)
- Responsive down to 320px
- No build step needed: CSS and JS live in `public/css/app.css` and `public/js/app.js`

## Languages
Every page lives under a language prefix: `/en/...`, `/tr/...`, `/ar/...`.
- `/` redirects to the visitor's saved language, or their browser language
- The language switcher (top bar, mobile menu and footer) keeps you on the same page
- Translations are in `lang/tr.json` and `lang/ar.json`, keyed by the English text
- To add a language (e.g. French): add it in `config/locales.php` and create `lang/fr.json`

## Pages and routes
| Page | URL | Route name |
|---|---|---|
| Home | `/{locale}` | `home` |
| Explore (search and filters) | `/{locale}/explore?q=&category=&city=` | `explore` |
| All services | `/{locale}/services` | `services` |
| Cities | `/{locale}/cities` | `cities.index` |
| City detail | `/{locale}/cities/{slug}` | `cities.show` |
| Events | `/{locale}/events` | `events.index` |
| Event detail | `/{locale}/events/{slug}` | `events.show` |
| Live offers | `/{locale}/offers` | `offers` |
| Provider profile | `/{locale}/providers/{slug}` | `providers.show` |
| About us | `/{locale}/about` | `about` |
| FAQ | `/{locale}/faq` | `faq` |
| Contact (GET + POST) | `/{locale}/contact` | `contact`, `contact.send` |
| Newsletter (POST) | `/{locale}/newsletter` | `newsletter` |
| Sign in | `/{locale}/account/login` | `login` |
| Register | `/{locale}/account/register` | `register` |
| 404 page | any unknown URL | — |

`route('home')` automatically uses the current language; to switch, pass it: `route('home', ['locale' => 'ar'])`.

## Structure
```
app/Http/Controllers/   Home, Explore, City, Event, Offer, Provider, Page, Account, Locale
app/Http/Middleware/SetLocale.php   Sets the language from the URL
config/locales.php   Supported languages
lang/tr.json, lang/ar.json   Translations
app/Support/SiteData.php   Demo content (cities, providers, events, offers...). Can be swapped for DB models later
resources/views/layouts/app.blade.php   Main layout
resources/views/partials/   Header and footer
resources/views/components/   img, page-hero, section-head, provider-card, event-card, city-card
resources/views/pages/   One Blade file per page
public/css/app.css, public/js/app.js
```

## Installation
```bash
git clone https://github.com/rehmikhan2334/hiturkiye.git
cd hiturkiye
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```
Open http://127.0.0.1:8000

The demo does not need a database: sessions and cache use the `file` driver.
