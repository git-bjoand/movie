<?php

namespace App\Providers;

use App\Interfaces\MovieRepositoryInterface;
use App\Repositories\MovieRepository;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(MovieRepositoryInterface::class, MovieRepository::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrap();
    }
}
