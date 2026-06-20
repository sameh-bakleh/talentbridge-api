<?php

namespace App\Infrastructure\Queues\Jobs;

use App\Infrastructure\Persistence\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

final class SendApplicationSubmittedNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $applicationId) {}

    public function handle(): void
    {
        $application = Application::query()->with(['job.company', 'candidate'])->find($this->applicationId);
        if (! $application) {
            return;
        }

        Log::info('TalentBridge notification: application submitted', [
            'application_id' => $application->id,
            'job_id' => $application->job_id,
            'candidate_id' => $application->candidate_id,
        ]);
    }
}
