# HiTürkiye — Laravel Website (Demo)

A modern, animated, fully responsive redesign of **hiturkiye.com**, "Your Guide to Everything in Türkiye", built with Laravel.

## Features
- Every page has its own route, route name and page title
- Modern UI: hero slideshow with Ken Burns effect, rotating headline, typing search placeholder, AOS scroll animations, 3D tilt cards, counters, marquee, Swiper testimonials, countdowns, accordion FAQ, animated mobile menu
- Live images from Unsplash, with an automatic fallback if an image fails to load (no SVG images)
- Remix Icon font icons, Google Fonts (Plus Jakarta Sans and Fraunces)
- Responsive down to 320px
- No build step needed: CSS and JS live in `public/css/app.css` and `public/js/app.js`

## Pages and routes
| Page | URL | Route name |
|---|---|---|
| Home | `/` | `home` |
| Explore (search and filters) | `/explore?q=&category=&city=` | `explore` |
| All services | `/services` | `services` |
| Cities | `/cities` | `cities.index` |
| City detail | `/cities/{slug}` | `cities.show` |
| Events | `/events` | `events.index` |
| Event detail | `/events/{slug}` | `events.show` |
| Live offers | `/offers` | `offers` |
| Provider profile | `/providers/{slug}` | `providers.show` |
| About us | `/about` | `about` |
| FAQ | `/faq` | `faq` |
| Contact (GET + POST) | `/contact` | `contact`, `contact.send` |
| Newsletter (POST) | `/newsletter` | `newsletter` |
| Sign in | `/account/login` | `login` |
| Register | `/account/register` | `register` |
| 404 page | any unknown URL | — |

## Structure
```
app/Http/Controllers/   Home, Explore, City, Event, Offer, Provider, Page, Account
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
