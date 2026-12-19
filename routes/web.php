<?php

use App\Http\Controllers\ComicController;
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
    Route::get('/robots.txt', [ComicController::class, 'robots'])->name('comic.robots');
});

Route::get('/comic/{slug?}', [ComicController::class, 'show'])->name('comic.show');
Route::get('/read/{comicSlug?}/{chapterSlug?}', [ComicController::class, 'read'])->name('comic.read');
Route::get('/proxy/image', [ComicController::class, 'proxyImage'])->name('comic.proxy');
