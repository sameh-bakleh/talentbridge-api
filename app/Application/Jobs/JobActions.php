<?php

namespace App\Application\Jobs;

use App\Domain\Jobs\Enums\EmploymentType;
use App\Domain\Jobs\Enums\JobLevel;
use App\Domain\Jobs\Enums\JobStatus;
use App\Infrastructure\Observability\AuditLogger;
use App\Infrastructure\Persistence\Models\JobPost;
use App\Infrastructure\Persistence\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

final class JobQueryService
{
    public function paginatePublished(
        ?string $city = null,
        ?EmploymentType $type = null,
        ?JobLevel $level = null,
        ?string $keyword = null,
        string $sort = 'newest',
        int $perPage = 15,
    ): LengthAwarePaginator {
        $query = JobPost::query()
            ->with('company')
            ->where('status', JobStatus::Published);

        if ($city) {
            $query->where('city', 'like', '%'.$city.'%');
        }
        if ($type) {
            $query->where('employment_type', $type);
        }
        if ($level) {
            $query->where('level', $level);
        }
        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', '%'.$keyword.'%')
                    ->orWhere('description', 'like', '%'.$keyword.'%');
            });
        }

        $query->orderBy(
            'published_at',
            $sort === 'oldest' ? 'asc' : 'desc',
        );

        return $query->paginate($perPage);
    }

    public function findPublished(int $id): ?JobPost
    {
        return JobPost::query()
            ->with('company')
            ->where('id', $id)
            ->where('status', JobStatus::Published)
            ->first();
    }
}

final class CreateJobAction
{
    public function __construct(private AuditLogger $audit) {}

    public function execute(User $user, array $data): JobPost
    {
        $company = $user->company;
        if (! $company) {
            throw ValidationException::withMessages(['company' => ['Company profile required.']]);
        }

        $job = JobPost::query()->create([
            'company_id' => $company->id,
            'title' => $data['title'],
            'description' => $data['description'],
            'city' => $data['city'],
            'employment_type' => $data['employment_type'],
            'level' => $data['level'],
            'salary_min' => $data['salary_min'] ?? null,
            'salary_max' => $data['salary_max'] ?? null,
            'status' => JobStatus::Draft,
        ]);

        $this->audit->log($user, 'job.created', JobPost::class, $job->id);

        return $job->load('company');
    }
}

final class PublishJobAction
{
    public function __construct(private AuditLogger $audit) {}

    public function execute(User $user, JobPost $job): JobPost
    {
        $this->assertCompanyOwnsJob($user, $job);

        $job->update([
            'status' => JobStatus::PendingReview,
        ]);

        $this->audit->log($user, 'job.submitted_for_review', JobPost::class, $job->id);

        return $job->fresh('company');
    }

    private function assertCompanyOwnsJob(User $user, JobPost $job): void
    {
        if ($user->company?->id !== $job->company_id) {
            throw ValidationException::withMessages(['job' => ['Not authorized for this job.']]);
        }
    }
}
