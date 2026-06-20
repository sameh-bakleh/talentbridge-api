<?php

namespace App\Interfaces\GraphQL\Queries;

use App\Infrastructure\Persistence\Models\Application;
use App\Infrastructure\Persistence\Models\User;
use Illuminate\Validation\ValidationException;

final class CompanyApplicationsQuery
{
    public function __invoke($_, array $args)
    {
        /** @var User $user */
        $user = auth()->user();
        $companyId = $user->company?->id;

        if (! $companyId) {
            throw ValidationException::withMessages(['company' => ['Company profile required.']]);
        }

        return Application::query()
            ->with(['job', 'candidate'])
            ->whereHas('job', fn ($q) => $q->where('company_id', $companyId))
            ->latest()
            ->get();
    }
}
