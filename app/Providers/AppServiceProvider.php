<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            \Src\Domain\Property\Repositories\PropertyRepositoryInterface::class,
            \Src\Infrastructure\Persistence\Repositories\EloquentPropertyRepository::class
        );

        $this->app->bind(
            \Src\Domain\Review\Repositories\ReviewRepositoryInterface::class,
            \Src\Infrastructure\Persistence\Repositories\EloquentReviewRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\Gate::after(function ($user, $ability) {
            return $user->hasRole('super-admin') ? true : null;
        });
    }
}
