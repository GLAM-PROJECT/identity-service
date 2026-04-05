<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Identity\User\Domain\Repository\UserRepository;
use Src\Identity\User\Domain\Services\PasswordHasher;
use Src\Identity\User\Domain\Services\TokenGenerator;
use Src\Identity\User\Infrastructure\Persistence\Eloquent\EloquentUserRepository;
use Src\Identity\User\Infrastructure\Services\JwtTokenGenerator;
use Src\Identity\User\Infrastructure\Services\LaravelPasswordHasher;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PasswordHasher::class, LaravelPasswordHasher::class);
        $this->app->bind(UserRepository::class, EloquentUserRepository::class);
        $this->app->bind(TokenGenerator::class, JwtTokenGenerator::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
