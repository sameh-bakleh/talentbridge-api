<?php

namespace App\Interfaces\GraphQL\Queries;

use App\Application\Admin\AdminJobReviewService;
use App\Infrastructure\Persistence\Models\User;

final class PendingJobsQuery
{
    public function __construct(private AdminJobReviewService $admin) {}

    public function __invoke($_, array $args): array
    {
        /** @var User $user */
        $user = auth()->user();
        $paginator = $this->admin->pendingJobs($args['perPage'] ?? 20);

        return [
            'data' => $paginator->items(),
            'paginatorInfo' => [
                'currentPage' => $paginator->currentPage(),
                'lastPage' => $paginator->lastPage(),
                'total' => $paginator->total(),
                'perPage' => $paginator->perPage(),
                'hasMorePages' => $paginator->hasMorePages(),
            ],
        ];
    }
}
