<?php

namespace App\Application\Admin;

use App\Domain\Jobs\Enums\JobStatus;
use App\Infrastructure\Observability\AuditLogger;
use App\Infrastructure\Persistence\Models\JobPost;
use App\Infrastructure\Persistence\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

final class AdminJobReviewService
{
    public function __construct(private AuditLogger $audit) {}

    public function pendingJobs(int $perPage = 20): LengthAwarePaginator
    {
        return JobPost::query()
            ->with('company')
            ->where('status', JobStatus::PendingReview)
            ->latest()
            ->paginate($perPage);
    }

    public function approve(User $admin, JobPost $job): JobPost
    {
        $this->assertAdmin($admin);

        if ($job->status !== JobStatus::PendingReview) {
            throw ValidationException::withMessages(['job' => ['Job is not pending review.']]);
        }

        $job->update([
            'status' => JobStatus::Published,
            'published_at' => now(),
        ]);

        $this->audit->log($admin, 'job.approved', JobPost::class, $job->id);

        return $job->fresh('company');
    }

    public function reject(User $admin, JobPost $job, ?string $reason = null): JobPost
    {
        $this->assertAdmin($admin);

        if ($job->status !== JobStatus::PendingReview) {
            throw ValidationException::withMessages(['job' => ['Job is not pending review.']]);
        }

        $job->update(['status' => JobStatus::Rejected]);

        $this->audit->log($admin, 'job.rejected', JobPost::class, $job->id, [
            'reason' => $reason,
        ]);

        return $job->fresh('company');
    }

    private function assertAdmin(User $user): void
    {
        if (! $user->isAdmin()) {
            throw ValidationException::withMessages(['role' => ['Admin access required.']]);
        }
    }
}
