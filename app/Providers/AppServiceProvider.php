<?php

namespace App\Providers;

use App\Models\Admin;
use App\Models\Cruise;
use App\Models\Package;
use App\Models\Service;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Paginator::useBootstrapFive();

        // Relation::enforceMorphMap([
        //     'package' => Package::class,
        //     'cruise' => Cruise::class,
        //     'service' => Service::class,
        // ]);

        Relation::enforceMorphMap([
            'admin'   => Admin::class,
            'package' => Package::class,
            'cruise'  => Cruise::class,
            'service' => Service::class,
        ]);

        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        Gate::policy(\App\Models\Booking::class, \App\Policies\BookingPolicy::class);
        Gate::policy(\App\Models\Wishlist::class, \App\Policies\WishlistPolicy::class);

        Blade::if('admin', fn () => auth('admin')->check());
        Blade::if('customer', fn () => auth('web')->check());
    }
}
