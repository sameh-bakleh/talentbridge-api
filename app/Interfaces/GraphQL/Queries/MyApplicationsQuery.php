<?php

namespace App\Interfaces\GraphQL\Queries;

use App\Infrastructure\Persistence\Models\Application;
use App\Infrastructure\Persistence\Models\User;

final class MyApplicationsQuery
{
    public function __invoke($_, array $args)
    {
        /** @var User $user */
        $user = auth()->user();

        return Application::query()
            ->with(['job.company'])
            ->where('candidate_id', $user->id)
            ->latest()
            ->get();
    }
}
