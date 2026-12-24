<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeadController;
use Illuminate\Support\Facades\Route;

Route::get('/language/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['ar', 'en'], true), 404);
    session(['locale' => $locale]);

    return back();
})->name('language.switch');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [HomeController::class, 'services'])->name('services.index');
Route::get('/services/{service:slug}', [HomeController::class, 'service'])->name('services.show');
Route::get('/products', [HomeController::class, 'products'])->name('products.index');
Route::get('/products/{product:slug}', [HomeController::class, 'product'])->name('products.show');
Route::get('/about', fn () => view('about'))->name('about');
Route::get('/privacy', fn () => view('privacy'))->name('privacy');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [LeadController::class, 'contact'])->middleware('throttle:5,1')->name('contact.store');
Route::post('/request-demo', [LeadController::class, 'demo'])->middleware('throttle:5,1')->name('demo.store');
