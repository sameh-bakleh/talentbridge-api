<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Laravel\Horizon\Horizon;

class HorizonServiceProvider extends \Laravel\Horizon\HorizonServiceProvider
{
    protected function gate(): void
    {
        Gate::define('viewHorizon', function ($user = null) {
            return app()->environment('local', 'testing')
                || ($user?->isAdmin() ?? false);
        });
    }

    protected function authorization(): void
    {
        $this->gate();

        Horizon::auth(function ($request) {
            return Gate::check('viewHorizon', [$request->user()]);
        });
    }
}
