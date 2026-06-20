<?php

namespace App\Application\Applications;

use App\Domain\Applications\Enums\ApplicationStatus;
use App\Domain\Applications\Events\ApplicationStatusChanged;
use App\Domain\Applications\Events\ApplicationSubmitted;
use App\Domain\Jobs\Enums\JobStatus;
use App\Infrastructure\Observability\AuditLogger;
use App\Infrastructure\Persistence\Models\Application;
use App\Infrastructure\Persistence\Models\JobPost;
use App\Infrastructure\Persistence\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\ValidationException;

final class ApplyToJobAction
{
    public function __construct(private AuditLogger $audit) {}

    public function execute(User $candidate, JobPost $job, ?string $coverLetter = null): Application
    {
        if (! $candidate->isCandidate()) {
            throw ValidationException::withMessages(['role' => ['Only candidates can apply.']]);
        }

        if ($job->status !== JobStatus::Published) {
            throw ValidationException::withMessages(['job' => ['Job is not open for applications.']]);
        }

        if (Application::query()->where('job_id', $job->id)->where('candidate_id', $candidate->id)->exists()) {
            throw ValidationException::withMessages(['job' => ['You have already applied to this job.']]);
        }

        try {
            $application = Application::query()->create([
                'job_id' => $job->id,
                'candidate_id' => $candidate->id,
                'status' => ApplicationStatus::Submitted,
                'cover_letter' => $coverLetter,
            ]);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['job' => ['You have already applied to this job.']]);
        }

        $this->audit->log($candidate, 'application.submitted', Application::class, $application->id);
        ApplicationSubmitted::dispatch($application);

        return $application->load(['job.company', 'candidate']);
    }
}

final class UpdateApplicationStatusAction
{
    public function __construct(private AuditLogger $audit) {}

    public function execute(User $companyUser, Application $application, ApplicationStatus $status): Application
    {
        $job = $application->job;
        if ($companyUser->company?->id !== $job->company_id) {
            throw ValidationException::withMessages(['application' => ['Not authorized.']]);
        }

        $previous = $application->status->value;
        $application->update(['status' => $status]);
        $application->refresh();

        $this->audit->log($companyUser, 'application.status_updated', Application::class, $application->id, [
            'from' => $previous,
            'to' => $status->value,
        ]);

        ApplicationStatusChanged::dispatch($application, $previous);

        return $application->load(['job.company', 'candidate']);
    }
}
