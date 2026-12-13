<?php

namespace App\Providers;

use App\Models\ContactMessage;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Route::bind('contact', fn (string $value) => ContactMessage::query()->findOrFail($value));
    }
}
