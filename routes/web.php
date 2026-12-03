<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProviderController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| HiTürkiye — Web Routes
|--------------------------------------------------------------------------
| Every page has its own route + name, under a language prefix:
| /en/..., /tr/..., /ar/...
*/

Route::get('/', [LocaleController::class, 'redirect'])->name('root');

Route::prefix('{locale}')
    ->where(['locale' => implode('|', array_keys(config('locales.supported')))])
    ->middleware(SetLocale::class)
    ->group(function () {
        Route::get('/', [HomeController::class, 'index'])->name('home');

        Route::get('/explore', [ExploreController::class, 'index'])->name('explore');
        Route::get('/services', [ExploreController::class, 'services'])->name('services');

        Route::get('/cities', [CityController::class, 'index'])->name('cities.index');
        Route::get('/cities/{slug}', [CityController::class, 'show'])->name('cities.show');

        Route::get('/events', [EventController::class, 'index'])->name('events.index');
        Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');

        Route::get('/offers', [OfferController::class, 'index'])->name('offers');

        Route::get('/providers/{slug}', [ProviderController::class, 'show'])->name('providers.show');

        Route::get('/about', [PageController::class, 'about'])->name('about');
        Route::get('/faq', [PageController::class, 'faq'])->name('faq');
        Route::get('/contact', [PageController::class, 'contact'])->name('contact');
        Route::post('/contact', [PageController::class, 'sendContact'])->name('contact.send');
        Route::post('/newsletter', [PageController::class, 'newsletter'])->name('newsletter');

        Route::get('/account/login', [AccountController::class, 'login'])->name('login');
        Route::get('/account/register', [AccountController::class, 'register'])->name('register');
    });
