<?php

use App\Http\Controllers\ComicController;
use App\Http\Controllers\LegalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ComicController::class, 'index'])->name('comic.index');

Route::withoutMiddleware([
    \Illuminate\Cookie\Middleware\EncryptCookies::class,
    \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
    \Illuminate\Session\Middleware\StartSession::class,
    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
])->group(function () {
    Route::get('/sitmap.xml', [ComicController::class, 'sitemap'])->name('comic.sitemap');
    Route::get('/sitemap.xml', [ComicController::class, 'sitemap']); // alias for crawlers/tools expecting standard name
    Route::get('/robots.txt', [ComicController::class, 'robots'])->name('comic.robots');
    Route::get('/ads.txt', [ComicController::class, 'adsTxt'])->name('ads.txt');
});

Route::get('/dmca', [LegalController::class, 'dmca'])->name('legal.dmca');
Route::get('/privacy', [LegalController::class, 'privacy'])->name('legal.privacy');
Route::get('/terms', [LegalController::class, 'terms'])->name('legal.terms');
Route::get('/2257', [LegalController::class, 'compliance2257'])->name('legal.2257');
Route::get('/comic/{slug?}', [ComicController::class, 'show'])->name('comic.show');
Route::get('/read/{comicSlug?}/{chapterSlug?}', [ComicController::class, 'read'])->name('comic.read');
Route::get('/proxy/image', [ComicController::class, 'proxyImage'])->name('comic.proxy');
