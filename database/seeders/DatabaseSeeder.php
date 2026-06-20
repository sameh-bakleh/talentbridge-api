<?php

namespace Database\Seeders;

use App\Domain\Applications\Enums\ApplicationStatus;
use App\Domain\Identity\Enums\UserRole;
use App\Domain\Jobs\Enums\EmploymentType;
use App\Domain\Jobs\Enums\JobLevel;
use App\Domain\Jobs\Enums\JobStatus;
use App\Infrastructure\Persistence\Models\Application;
use App\Infrastructure\Persistence\Models\CandidateProfile;
use App\Infrastructure\Persistence\Models\Company;
use App\Infrastructure\Persistence\Models\JobPost;
use App\Infrastructure\Persistence\Models\SavedJob;
use App\Infrastructure\Persistence\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->create([
            'name' => 'TalentBridge Admin',
            'email' => 'admin@talentbridge.demo',
            'password' => Hash::make('password'),
            'role' => UserRole::Admin,
        ]);

        $companyUser = User::query()->create([
            'name' => 'Acme Talent GmbH',
            'email' => 'company@talentbridge.demo',
            'password' => Hash::make('password'),
            'role' => UserRole::Company,
        ]);

        $company = Company::query()->create([
            'owner_id' => $companyUser->id,
            'name' => 'Acme Talent GmbH',
            'city' => 'Berlin',
            'description' => 'EU-focused engineering hiring partner.',
            'website' => 'https://acme-talent.example',
        ]);

        $candidate = User::query()->create([
            'name' => 'Alex Candidate',
            'email' => 'candidate@talentbridge.demo',
            'password' => Hash::make('password'),
            'role' => UserRole::Candidate,
        ]);

        CandidateProfile::query()->create([
            'user_id' => $candidate->id,
            'headline' => 'Senior iOS Engineer',
            'city' => 'Berlin',
            'bio' => 'Swift, TCA, GraphQL, and product-minded mobile engineering.',
        ]);

        $jobs = collect([
            [
                'title' => 'Senior iOS Engineer (TCA)',
                'description' => 'Build a recruitment marketplace iOS client with SwiftUI, TCA, and GraphQL.',
                'city' => 'Berlin',
                'employment_type' => EmploymentType::FullTime,
                'level' => JobLevel::Senior,
                'salary_min' => 75000,
                'salary_max' => 95000,
                'status' => JobStatus::Published,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Laravel Backend Engineer',
                'description' => 'Design DDD modules, GraphQL APIs, Horizon queues, and observability.',
                'city' => 'Munich',
                'employment_type' => EmploymentType::Remote,
                'level' => JobLevel::Mid,
                'salary_min' => 65000,
                'salary_max' => 85000,
                'status' => JobStatus::Published,
                'published_at' => now()->subDay(),
            ],
            [
                'title' => 'Staff Mobile Architect',
                'description' => 'Lead mobile platform decisions across iOS and shared GraphQL contracts.',
                'city' => 'Hamburg',
                'employment_type' => EmploymentType::Contract,
                'level' => JobLevel::Lead,
                'salary_min' => 90000,
                'salary_max' => 120000,
                'status' => JobStatus::PendingReview,
            ],
        ])->map(fn (array $data) => JobPost::query()->create([
            ...$data,
            'company_id' => $company->id,
        ]));

        $publishedJob = $jobs->first();

        SavedJob::query()->create([
            'user_id' => $candidate->id,
            'job_id' => $publishedJob->id,
        ]);

        Application::query()->create([
            'job_id' => $jobs[1]->id,
            'candidate_id' => $candidate->id,
            'status' => ApplicationStatus::Submitted,
            'cover_letter' => 'Interested in GraphQL + DDD backend pairing with mobile.',
        ]);

        unset($admin);
    }
}
