<?php

namespace App\Application\Candidates;

use App\Infrastructure\Observability\AuditLogger;
use App\Infrastructure\Persistence\Models\JobPost;
use App\Infrastructure\Persistence\Models\SavedJob;
use App\Infrastructure\Persistence\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

final class SaveJobAction
{
    public function __construct(private AuditLogger $audit) {}

    public function execute(User $candidate, JobPost $job): SavedJob
    {
        if (! $candidate->isCandidate()) {
            throw ValidationException::withMessages(['role' => ['Only candidates can save jobs.']]);
        }

        $saved = SavedJob::query()->firstOrCreate([
            'user_id' => $candidate->id,
            'job_id' => $job->id,
        ]);

        $this->audit->log($candidate, 'job.saved', SavedJob::class, $saved->id);

        return $saved->load('job.company');
    }
}

final class UnsaveJobAction
{
    public function __construct(private AuditLogger $audit) {}

    public function execute(User $candidate, JobPost $job): bool
    {
        $deleted = SavedJob::query()
            ->where('user_id', $candidate->id)
            ->where('job_id', $job->id)
            ->delete();

        if ($deleted) {
            $this->audit->log($candidate, 'job.unsaved', JobPost::class, $job->id);
        }

        return (bool) $deleted;
    }
}

final class ListSavedJobsQuery
{
    /** @return Collection<int, SavedJob> */
    public function execute(User $candidate): Collection
    {
        return SavedJob::query()
            ->with(['job.company'])
            ->where('user_id', $candidate->id)
            ->latest()
            ->get();
    }
}
