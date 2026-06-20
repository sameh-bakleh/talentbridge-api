<?php

namespace App\Application\Notifications;

use App\Domain\Applications\Events\ApplicationStatusChanged;
use App\Domain\Applications\Events\ApplicationSubmitted;
use App\Infrastructure\Queues\Jobs\SendApplicationStatusNotification;
use App\Infrastructure\Queues\Jobs\SendApplicationSubmittedNotification;

final class DispatchApplicationNotifications
{
    public function handleSubmitted(ApplicationSubmitted $event): void
    {
        SendApplicationSubmittedNotification::dispatch($event->application->id);
    }

    public function handleStatusChanged(ApplicationStatusChanged $event): void
    {
        SendApplicationStatusNotification::dispatch(
            $event->application->id,
            $event->previousStatus,
        );
    }
}
