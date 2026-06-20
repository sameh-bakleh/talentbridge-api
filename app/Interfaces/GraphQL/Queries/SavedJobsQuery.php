<?php

namespace App\Interfaces\GraphQL\Queries;

use App\Application\Candidates\ListSavedJobsQuery;
use App\Infrastructure\Persistence\Models\User;

final class SavedJobsQuery
{
    public function __construct(private ListSavedJobsQuery $query) {}

    public function __invoke($_, array $args)
    {
        /** @var User $user */
        $user = auth()->user();

        return $this->query->execute($user);
    }
}
