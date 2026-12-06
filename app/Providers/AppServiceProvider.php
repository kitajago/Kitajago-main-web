<?php

namespace App\Providers;

use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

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
        View::composer('layouts.auth', function ($view) {
            $view->with('policyLinks', DB::table('portal_settings')->whereIn('key', ['privacy', 'terms'])->pluck('value', 'key'));
        });
        Livewire::addPersistentMiddleware([CheckRole::class]);
    }
}
