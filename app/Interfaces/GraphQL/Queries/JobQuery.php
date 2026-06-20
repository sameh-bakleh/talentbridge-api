<?php

namespace App\Interfaces\GraphQL\Queries;

use App\Application\Jobs\JobQueryService;
use App\Infrastructure\Persistence\Models\JobPost;

final class JobQuery
{
    public function __construct(private JobQueryService $jobs) {}

    public function __invoke($_, array $args): ?JobPost
    {
        return $this->jobs->findPublished((int) $args['id']);
    }
}
