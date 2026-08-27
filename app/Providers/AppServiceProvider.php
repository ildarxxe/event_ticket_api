<?php

namespace App\Providers;

use App\Contracts\Repositories\UserRepositoryInterface;
use app\Contracts\Services\SessionServiceInterface;
use App\Contracts\Services\UserServiceInterface;
use App\Repositories\UserRepository;
use App\Services\SanctumSessionService;
use App\Services\UserService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(SessionServiceInterface::class, SanctumSessionService::class);
        $this->app->bind(UserServiceInterface::class, UserService::class);

        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
