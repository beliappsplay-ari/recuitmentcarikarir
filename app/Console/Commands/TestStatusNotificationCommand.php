<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\AppliedJob;
use App\Models\User;
use App\Events\ApplicationStatusChanged;
use App\Notifications\Website\Candidate\ApplicationStatusChangedNotification;

class TestStatusNotificationCommand extends Command
{
    protected $signature = 'test:status-notification {user_id?} {application_id?}';
    protected $description = 'Test status change notification for candidate';

    public function handle()
    {
        $userId = $this->argument('user_id') ?? 1;
        $applicationId = $this->argument('application_id') ?? 1;

        $this->info("Testing notification system...");

        // Find user
        $user = User::find($userId);
        if (!$user) {
            $this->error("User not found with ID: {$userId}");
            return 1;
        }

        // Find application
        $appliedJob = AppliedJob::with(['candidate.user', 'job.company', 'applicationGroup'])
                                ->find($applicationId);
        if (!$appliedJob) {
            $this->error("Application not found with ID: {$applicationId}");
            return 1;
        }

        $this->info("User: " . $user->name);
        $this->info("Application: " . $appliedJob->job->title);
        $this->info("Current Status: " . $appliedJob->applicationGroup->name);

        // Test notification directly
        try {
            $user->notify(new ApplicationStatusChangedNotification(
                $appliedJob, 
                $appliedJob->applicationGroup, 
                $appliedJob->applicationGroup
            ));
            
            $this->info("✅ Notification sent successfully!");
            
            // Check if notification was created in database
            $notification = $user->notifications()->latest()->first();
            if ($notification) {
                $this->info("✅ Notification created in database");
                $this->info("   Type: " . $notification->type);
                $this->info("   Data: " . json_encode($notification->data));
            } else {
                $this->error("❌ No notification found in database");
            }
            
        } catch (\Exception $e) {
            $this->error("❌ Error sending notification: " . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
