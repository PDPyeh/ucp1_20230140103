<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Product;
use App\Policies\ProductPolicy;
use Illuminate\Support\Str;
use Dedoc\Scramble\Scramble;
use Illuminate\Routing\Route;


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
        /**
         * GATES untuk Authorization/Permission
         * Gates adalah cara sederhana untuk otorisasi satu aksi
         */

        // Gate: manage-product
        // Hanya user dengan role 'admin' yang bisa manage (create, update, delete) product
        Gate::define('manage-product', function (User $user) {
            return $user->role === 'admin';
        });

        // Gate: manage-category
        // Hanya user dengan role 'admin' yang bisa manage (create, update, delete) category
        // User biasa hanya bisa melihat daftar category (read-only)
        Gate::define('manage-category', function (User $user) {
            return $user->role === 'admin';
        });

        // Policy untuk Product model (untuk complex authorization logic)
        Gate::policy(Product::class, ProductPolicy::class);

        Scramble::configure()
            ->routes(function (Route $route) {
             return Str::startsWith($route->uri, 'api/');
        });

        Gate::define('viewApiDocs', function () {
            return true;
        });
    }
}
