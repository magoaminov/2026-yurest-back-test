<?php

declare(strict_types=1);

namespace App\Core\Reservation\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use App\Core\Reservation\Domain\Repositories\ReservationRepository;
use App\Core\Reservation\Infrastructure\Persistence\Repositories\EloquentReservationRepository;

final class ReservationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ReservationRepository::class, EloquentReservationRepository::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../Persistence/Migrations');
    }
}
