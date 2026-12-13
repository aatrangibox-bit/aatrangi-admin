<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Catalog\CategoryController;
use App\Http\Controllers\Catalog\GiftPersonController;
use App\Http\Controllers\Catalog\OccasionController;
use App\Http\Controllers\Catalog\PriceBandController;
use App\Http\Controllers\Catalog\ProductController;
use App\Http\Controllers\Catalog\VendorController;
use App\Http\Controllers\ContactQueryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmailTemplateController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StaticPageController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->except(['show'])->parameters([
        'categories' => 'id',
    ]);
    Route::resource('gift-persons', GiftPersonController::class)->except(['show'])->parameters([
        'gift-persons' => 'id',
    ]);
    Route::resource('occasions', OccasionController::class)->except(['show'])->parameters([
        'occasions' => 'id',
    ]);
    Route::resource('price-bands', PriceBandController::class)->except(['show'])->parameters([
        'price-bands' => 'id',
    ]);
    Route::resource('vendors', VendorController::class)->except(['show']);

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');

    Route::resource('customers', CustomerController::class);

    Route::get('/contacts', [ContactQueryController::class, 'index'])->name('contacts.index');
    Route::get('/contacts/{contact}', [ContactQueryController::class, 'show'])->name('contacts.show');
    Route::delete('/contacts/{contact}', [ContactQueryController::class, 'destroy'])->name('contacts.destroy');

    Route::resource('email-templates', EmailTemplateController::class)->except(['show']);
    Route::resource('static-pages', StaticPageController::class)->except(['show']);

    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
});
