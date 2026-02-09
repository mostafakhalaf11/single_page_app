<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(\App\Interfaces\UserInterface::class, \App\Repositories\UserRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Inertia::share([
            'auth' => fn() => [
                'user' => Auth::user(),
                'can' => Auth::check() ? [
                    // Users CRUD
                    'users' => [
                        'viewAny' => Auth::user()->can('viewAny', User::class),
                        'create' => Auth::user()->can('create', User::class),
                        'update' => Auth::user()->can('update', Auth::user(), User::class),
                        'delete' => Auth::user()->can('delete', Auth::user(), User::class),
                    ],
                    // New CRUD
                    'new' => [],
                    // Add more models here...
                ] : [],
            ],
        ]);

        // Register the Observers to dispatch events
        User::observe(\App\Observers\UserObserver::class);
    }
}
