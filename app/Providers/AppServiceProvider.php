<?php

namespace App\Providers;

use App\Application\Notifications\DispatchApplicationNotifications;
use App\Domain\Applications\Events\ApplicationStatusChanged;
use App\Domain\Applications\Events\ApplicationSubmitted;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Event::listen(ApplicationSubmitted::class, [DispatchApplicationNotifications::class, 'handleSubmitted']);
        Event::listen(ApplicationStatusChanged::class, [DispatchApplicationNotifications::class, 'handleStatusChanged']);
    }
}
