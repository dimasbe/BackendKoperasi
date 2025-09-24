<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\Interfaces\AnggotaInterface;
use App\Contracts\Repository\AnggotaRepository;
use App\Contracts\Interfaces\SimpananInterface;
use App\Contracts\Repository\SimpananRepository;
use App\Contracts\Interfaces\PinjamanInterface;
use App\Contracts\Repository\PinjamanRepository;
use App\Contracts\Interfaces\NotifikasiInterface;
use App\Contracts\Repository\NotifikasiRepository;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AnggotaInterface::class, AnggotaRepository::class);
        $this->app->bind(SimpananInterface::class, SimpananRepository::class);
        $this->app->bind(PinjamanInterface::class, PinjamanRepository::class);
        $this->app->bind(NotifikasiInterface::class, NotifikasiRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
