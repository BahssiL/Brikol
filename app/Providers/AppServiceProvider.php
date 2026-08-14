<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;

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
        //
    }
    public function redirectTo()
    {
        if (Auth::check()) {
            $role = Auth::user()->role;
            if ($role === 'worker') {
                return '/worker/dashboard';
        } elseif ($role === 'client') {
            return '/client/dashboard';
        } elseif ($role === 'admin') {
            return '/admin/dashboard';
        }
    }
    return '/';
    
}
}

