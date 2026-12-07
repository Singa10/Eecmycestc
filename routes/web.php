<?php

use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/en');

// Public site in three languages: /en, /am, /om
Route::prefix('{locale}')->where(['locale' => 'en|am|om'])->middleware(SetLocale::class)->group(function () {
    Route::view('/', 'home')->name('home');
    foreach (['about', 'programs', 'admissions', 'announcements', 'donate', 'contact'] as $page) {
        Route::view('/' . $page, $page)->name($page);
    }
});
