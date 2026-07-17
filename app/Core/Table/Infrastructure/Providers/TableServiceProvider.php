<?php

declare(strict_types=1);

namespace App\Core\Table\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use App\Core\Table\Domain\Repositories\TableRepository;
use App\Core\Table\Infrastructure\Persistence\Repositories\EloquentTableRepository;

final class TableServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(TableRepository::class, EloquentTableRepository::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../Persistence/Migrations');
    }
}
