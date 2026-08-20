<?php

namespace App\Providers;

use App\Models\Keberatan;
use App\Models\Permohonan;
use App\Observers\KeberatanObserver;
use App\Observers\PermohonanObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Permohonan::observe(PermohonanObserver::class);
        Keberatan::observe(KeberatanObserver::class);
    }
}
