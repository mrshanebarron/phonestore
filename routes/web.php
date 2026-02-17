<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ContentController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/{slug}', [ShopController::class, 'show'])->name('shop.show');
Route::get('/brand/{slug}', [ShopController::class, 'brand'])->name('brand.show');
Route::get('/deals', [ContentController::class, 'deals'])->name('deals');
Route::get('/trade-in', [ContentController::class, 'tradeIn'])->name('trade-in');
Route::get('/about', [ContentController::class, 'about'])->name('about');
Route::get('/contact', [ContentController::class, 'contact'])->name('contact');
Route::get('/privacy', [ContentController::class, 'privacy'])->name('privacy');
Route::get('/terms', [ContentController::class, 'terms'])->name('terms');
