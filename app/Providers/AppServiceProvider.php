<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Support\Facades\View;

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
        // Grant all abilities to Admin role users
        Gate::before(function ($user, $ability) {
            return $user->hasRole('Admin') ? true : null;
        });

        // Log Authentication Events
        Event::listen(Login::class, function (Login $event) {
            activity('auth')
                ->causedBy($event->user)
                ->log('logged in');
        });

        Event::listen(Logout::class, function (Logout $event) {
            activity('auth')
                ->causedBy($event->user)
                ->log('logged out');
        });

        // Share Brand Settings with all views
        if (!$this->app->runningInConsole()) {
            try {
                View::share('brand', [
                    'logo' => Setting::get('brand_logo'),
                    'main_color' => Setting::get('main_color', '#4f46e5'),
                    'accent_color' => Setting::get('accent_color', '#0ea5e9'),
                ]);
            } catch (\Exception $e) {
                // Database might not be ready during initial setup
            }
        }
    }
}
