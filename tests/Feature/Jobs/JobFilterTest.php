<?php

namespace Tests\Feature\Jobs;

use App\Domain\Jobs\Enums\EmploymentType;
use App\Domain\Jobs\Enums\JobLevel;
use App\Domain\Jobs\Enums\JobStatus;
use App\Infrastructure\Persistence\Models\Company;
use App\Infrastructure\Persistence\Models\JobPost;
use App\Infrastructure\Persistence\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_jobs_query_filters_by_city_and_keyword(): void
    {
        $companyUser = User::factory()->company()->create();
        $company = Company::query()->create([
            'owner_id' => $companyUser->id,
            'name' => 'Filter Co',
            'city' => 'Berlin',
        ]);

        JobPost::query()->create([
            'company_id' => $company->id,
            'title' => 'iOS Engineer Berlin',
            'description' => 'Swift TCA GraphQL',
            'city' => 'Berlin',
            'employment_type' => EmploymentType::FullTime,
            'level' => JobLevel::Senior,
            'status' => JobStatus::Published,
            'published_at' => now(),
        ]);

        JobPost::query()->create([
            'company_id' => $company->id,
            'title' => 'PHP Developer Munich',
            'description' => 'Laravel only',
            'city' => 'Munich',
            'employment_type' => EmploymentType::Remote,
            'level' => JobLevel::Mid,
            'status' => JobStatus::Published,
            'published_at' => now(),
        ]);

        $response = $this->postJson('/graphql', [
            'query' => <<<'GQL'
                query {
                  jobs(city: "Berlin", keyword: "iOS") {
                    data { title city }
                    paginatorInfo { total }
                  }
                }
            GQL,
        ]);

        $response->assertOk();
        $response->assertJsonPath('data.jobs.paginatorInfo.total', 1);
        $response->assertJsonPath('data.jobs.data.0.title', 'iOS Engineer Berlin');
    }
}
