<?php

namespace App\Providers;

use App\Models\Permohonan;
use App\Policies\PermohonanPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Permohonan::class => PermohonanPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
