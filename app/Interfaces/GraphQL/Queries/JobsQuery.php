<?php

namespace App\Interfaces\GraphQL\Queries;

use App\Application\Jobs\JobQueryService;
use App\Domain\Jobs\Enums\EmploymentType;
use App\Domain\Jobs\Enums\JobLevel;
use App\Infrastructure\GraphQL\GraphQLEnum;

final class JobsQuery
{
    public function __construct(private JobQueryService $jobs) {}

    public function __invoke($_, array $args): array
    {
        $paginator = $this->jobs->paginatePublished(
            city: $args['city'] ?? null,
            type: isset($args['type']) ? GraphQLEnum::parse(EmploymentType::class, $args['type']) : null,
            level: isset($args['level']) ? GraphQLEnum::parse(JobLevel::class, $args['level']) : null,
            keyword: $args['keyword'] ?? null,
            sort: $args['sort'] ?? 'newest',
            perPage: $args['perPage'] ?? 15,
        );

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
