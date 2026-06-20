<?php

namespace Tests\Feature\Applications;

use App\Domain\Applications\Enums\ApplicationStatus;
use App\Domain\Jobs\Enums\EmploymentType;
use App\Domain\Jobs\Enums\JobLevel;
use App\Domain\Jobs\Enums\JobStatus;
use App\Infrastructure\Persistence\Models\Application;
use App\Infrastructure\Persistence\Models\Company;
use App\Infrastructure\Persistence\Models\JobPost;
use App\Infrastructure\Persistence\Models\User;
use App\Infrastructure\Queues\Jobs\SendApplicationSubmittedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApplyToJobTest extends TestCase
{
    use RefreshDatabase;

    private function publishedJob(): JobPost
    {
        $companyUser = User::factory()->company()->create();
        $company = Company::query()->create([
            'owner_id' => $companyUser->id,
            'name' => 'Hire GmbH',
        ]);

        return JobPost::query()->create([
            'company_id' => $company->id,
            'title' => 'Backend Engineer',
            'description' => 'GraphQL API',
            'city' => 'Berlin',
            'employment_type' => EmploymentType::FullTime,
            'level' => JobLevel::Mid,
            'status' => JobStatus::Published,
            'published_at' => now(),
        ]);
    }

    public function test_candidate_can_apply_to_job(): void
    {
        Queue::fake();
        $job = $this->publishedJob();
        $candidate = User::factory()->candidate()->create();
        Sanctum::actingAs($candidate);

        $response = $this->postJson('/graphql', [
            'query' => <<<GQL
                mutation {
                  applyToJob(jobId: "{$job->id}", coverLetter: "Hello") {
                    id status
                  }
                }
            GQL,
        ], ['Authorization' => 'Bearer test']);

        $response->assertOk();
        $response->assertJsonPath('data.applyToJob.status', 'Submitted');
        Queue::assertPushed(SendApplicationSubmittedNotification::class);
    }

    public function test_candidate_cannot_apply_twice(): void
    {
        $job = $this->publishedJob();
        $candidate = User::factory()->candidate()->create();
        Sanctum::actingAs($candidate);

        Application::query()->create([
            'job_id' => $job->id,
            'candidate_id' => $candidate->id,
            'status' => ApplicationStatus::Submitted,
        ]);

        $response = $this->postJson('/graphql', [
            'query' => <<<GQL
                mutation { applyToJob(jobId: "{$job->id}") { id } }
            GQL,
        ]);

        $response->assertOk();
        $this->assertNotNull($response->json('errors'));
    }

    public function test_company_can_update_application_status(): void
    {
        Queue::fake();
        $job = $this->publishedJob();
        $companyUser = User::query()->find($job->company->owner_id);
        $candidate = User::factory()->candidate()->create();

        $application = Application::query()->create([
            'job_id' => $job->id,
            'candidate_id' => $candidate->id,
            'status' => ApplicationStatus::Submitted,
        ]);

        Sanctum::actingAs($companyUser);

        $response = $this->postJson('/graphql', [
            'query' => <<<GQL
                mutation {
                  updateApplicationStatus(id: "{$application->id}", status: REVIEWED) {
                    status
                  }
                }
            GQL,
        ]);

        $response->assertOk();
        $response->assertJsonPath('data.updateApplicationStatus.status', 'Reviewed');
    }
}
