<?php

namespace App\Interfaces\GraphQL\Fields;

use App\Infrastructure\Persistence\Models\JobPost;
use App\Infrastructure\Persistence\Models\SavedJob;

final class JobFields
{
    public function isSaved(JobPost $job): bool
    {
        $user = auth()->user();
        if (! $user) {
            return false;
        }

        return SavedJob::query()
            ->where('user_id', $user->id)
            ->where('job_id', $job->id)
            ->exists();
    }
}
