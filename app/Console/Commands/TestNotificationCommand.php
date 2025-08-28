<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\AppliedJob;
use App\Models\User;
use App\Notifications\Website\Candidate\ApplicationStatusChangedNotification;
use App\Notifications\Website\Candidate\CandidateHiredNotification;

class TestNotificationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:notification {--type=status} {--user_id=1} {--application_id=1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test notification system for candidate application status changes and hiring';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $type = $this->option('type');
        $userId = $this->option('user_id');
        $applicationId = $this->option('application_id');

        // Find user and application
        $user = User::find($userId);
        if (!$user) {
            $this->error("User with ID {$userId} not found!");
            return 1;
        }

        $appliedJob = AppliedJob::with(['candidate.user', 'job.company', 'applicationGroup'])
                                ->find($applicationId);
        if (!$appliedJob) {
            $this->error("Applied job with ID {$applicationId} not found!");
            return 1;
        }

        try {
            if ($type === 'status') {
                // Test status change notification
                $newStatus = $appliedJob->applicationGroup;
                $user->notify(new ApplicationStatusChangedNotification($appliedJob, $newStatus));
                $this->info("Application status change notification sent to {$user->name}");
            } elseif ($type === 'hire') {
                // Test hire notification
                $user->notify(new CandidateHiredNotification($appliedJob));
                $this->info("Candidate hired notification sent to {$user->name}");
            } else {
                $this->error("Invalid type. Use --type=status or --type=hire");
                return 1;
            }

            $this->info("Notification sent successfully!");
            return 0;

        } catch (\Exception $e) {
            $this->error("Error sending notification: " . $e->getMessage());
            return 1;
        }
    }
}
