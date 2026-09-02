<?php

namespace App\Providers;

use App\Models\Keberatan;
use App\Models\Permohonan;
use App\Models\VisitorLog;
use App\Observers\KeberatanObserver;
use App\Observers\PermohonanObserver;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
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

        // Share $visitorStats ke view layout publik dengan cache 15 menit (900 detik)
        View::composer('layouts.public', function ($view) {
            $stats = Cache::remember('visitor_stats', 900, function () {
                $now = now();
                return [
                    'today' => VisitorLog::where('visit_date', $now->toDateString())->count(),
                    'month' => VisitorLog::whereYear('visit_date', $now->year)->whereMonth('visit_date', $now->month)->count(),
                    'year' => VisitorLog::whereYear('visit_date', $now->year)->count(),
                    'total' => VisitorLog::count(),
                ];
            });

            $view->with('visitorStats', $stats);
        });
    }
}
