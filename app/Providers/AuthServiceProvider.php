<?php

namespace App\Providers;

use App\Models\Client;
use App\Models\SpinEntry;
use App\Models\Winner;
use App\Policies\ClientPolicy;
use App\Policies\SpinEntryPolicy;
use App\Policies\WinnerPolicy;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Client::class => ClientPolicy::class,
        SpinEntry::class => SpinEntryPolicy::class,
        Winner::class => WinnerPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
