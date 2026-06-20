<?php

namespace App\Interfaces\GraphQL\Mutations;

use App\Application\Admin\AdminJobReviewService;
use App\Application\Applications\ApplyToJobAction;
use App\Application\Applications\UpdateApplicationStatusAction;
use App\Application\Candidates\SaveJobAction;
use App\Application\Candidates\UnsaveJobAction;
use App\Application\Jobs\CreateJobAction;
use App\Application\Jobs\PublishJobAction;
use App\Domain\Applications\Enums\ApplicationStatus;
use App\Domain\Jobs\Enums\EmploymentType;
use App\Domain\Jobs\Enums\JobLevel;
use App\Infrastructure\GraphQL\GraphQLEnum;
use App\Infrastructure\Persistence\Models\Application;
use App\Infrastructure\Persistence\Models\JobPost;
use App\Infrastructure\Persistence\Models\User;

final class CreateJobMutation
{
    public function __construct(private CreateJobAction $action) {}

    public function __invoke($_, array $args): JobPost
    {
        /** @var User $user */
        $user = auth()->user();
        $input = $args['input'];

        return $this->action->execute($user, [
            'title' => $input['title'],
            'description' => $input['description'],
            'city' => $input['city'],
            'employment_type' => GraphQLEnum::parse(EmploymentType::class, $input['employmentType']),
            'level' => GraphQLEnum::parse(JobLevel::class, $input['level']),
            'salary_min' => $input['salaryMin'] ?? null,
            'salary_max' => $input['salaryMax'] ?? null,
        ]);
    }
}

final class PublishJobMutation
{
    public function __construct(private PublishJobAction $action) {}

    public function __invoke($_, array $args): JobPost
    {
        /** @var User $user */
        $user = auth()->user();
        $job = JobPost::query()->findOrFail($args['id']);

        return $this->action->execute($user, $job);
    }
}

final class SaveJobMutation
{
    public function __construct(private SaveJobAction $action) {}

    public function __invoke($_, array $args)
    {
        /** @var User $user */
        $user = auth()->user();
        $job = JobPost::query()->findOrFail($args['jobId']);

        return $this->action->execute($user, $job);
    }
}

final class UnsaveJobMutation
{
    public function __construct(private UnsaveJobAction $action) {}

    public function __invoke($_, array $args): bool
    {
        /** @var User $user */
        $user = auth()->user();
        $job = JobPost::query()->findOrFail($args['jobId']);

        return $this->action->execute($user, $job);
    }
}

final class ApplyToJobMutation
{
    public function __construct(private ApplyToJobAction $action) {}

    public function __invoke($_, array $args): Application
    {
        /** @var User $user */
        $user = auth()->user();
        $job = JobPost::query()->findOrFail($args['jobId']);

        return $this->action->execute($user, $job, $args['coverLetter'] ?? null);
    }
}

final class UpdateApplicationStatusMutation
{
    public function __construct(private UpdateApplicationStatusAction $action) {}

    public function __invoke($_, array $args): Application
    {
        /** @var User $user */
        $user = auth()->user();
        $application = Application::query()->findOrFail($args['id']);
        $status = GraphQLEnum::parse(ApplicationStatus::class, $args['status']);

        return $this->action->execute($user, $application, $status);
    }
}

final class ApproveJobMutation
{
    public function __construct(private AdminJobReviewService $admin) {}

    public function __invoke($_, array $args): JobPost
    {
        /** @var User $user */
        $user = auth()->user();
        $job = JobPost::query()->findOrFail($args['id']);

        return $this->admin->approve($user, $job);
    }
}

final class RejectJobMutation
{
    public function __construct(private AdminJobReviewService $admin) {}

    public function __invoke($_, array $args): JobPost
    {
        /** @var User $user */
        $user = auth()->user();
        $job = JobPost::query()->findOrFail($args['id']);

        return $this->admin->reject($user, $job, $args['reason'] ?? null);
    }
}
