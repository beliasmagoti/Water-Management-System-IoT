<?php

namespace App\Providers;
use Illuminate\Support\ServiceProvider;

use App\Repositories\DeviceRepository;
use App\Repositories\ReadingRepository;
use App\Repositories\AlertRepository;
use App\Repositories\UserRepository;

use App\Interface\DeviceRepositoryInterface;
use App\Interface\ReadingRepositoryInterface;
use App\Interface\AlertRepositoryInterface;
use App\Interface\UserRepositoryInterface;

class AppServiceProvider extends ServiceProvider
{
public function register(): void
{
    $this->app->bind(
        DeviceRepositoryInterface::class,
        DeviceRepository::class
    );

    $this->app->bind(
        ReadingRepositoryInterface::class,
        ReadingRepository::class
    );

    $this->app->bind(
        AlertRepositoryInterface::class,
        AlertRepository::class
    );

    $this->app->bind(
        UserRepositoryInterface::class,
        UserRepository::class
    );
}
}