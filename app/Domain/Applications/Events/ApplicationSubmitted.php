<?php

namespace App\Domain\Applications\Events;

use App\Infrastructure\Persistence\Models\Application;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class ApplicationSubmitted
{
    use Dispatchable, SerializesModels;

    public function __construct(public Application $application) {}
}
