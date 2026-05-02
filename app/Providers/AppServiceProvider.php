<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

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
        Schema::defaultStringLength(191);

        Gate::define('manage-accreditation-projects', function (User $user) {
        return $user->role === 'super_admin';
        });

        Gate::define('view-accreditation-projects', function (User $user) {
            return in_array($user->role, ['super_admin', 'special_user', 'normal_user']);
        });

        Gate::define('access-special-features', function (User $user) {
            return in_array($user->role, ['super_admin', 'special_user']);
        });
        }
}
