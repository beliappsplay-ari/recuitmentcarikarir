<?php

namespace App\Listeners;

use App\Events\ApplicationStatusChanged;
use App\Notifications\Website\Candidate\ApplicationStatusChangedNotification;
use App\Notifications\Website\Candidate\CandidateHiredNotification;
use App\Notifications\Website\Candidate\CandidateHiredFormNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendApplicationStatusNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ApplicationStatusChanged $event): void
    {
        try {
            $appliedJob = $event->appliedJob;
            $newStatus = $event->newStatus;
            $oldStatus = $event->oldStatus;

            // Check if candidate and user exist
            if (!$appliedJob->candidate || !$appliedJob->candidate->user) {
                Log::warning('ApplicationStatusChanged: Candidate or user not found for application ID: ' . $appliedJob->id);
                return;
            }

            $user = $appliedJob->candidate->user;

            // Log the status change
            Log::info('ApplicationStatusChanged: Sending notification to user ID: ' . $user->id . 
                     ' for application ID: ' . $appliedJob->id . 
                     ' New status: ' . $newStatus->name . 
                     ' Old status: ' . ($oldStatus ? $oldStatus->name : 'N/A'));

            // Send general status change notification
            $user->notify(new ApplicationStatusChangedNotification($appliedJob, $newStatus, $oldStatus));

            // If the new status is "hired" (application_group_id = 5), send special hire notification
            if ($newStatus->id == 5) {
                Log::info('ApplicationStatusChanged: Sending hire notification to user ID: ' . $user->id);
                $user->notify(new CandidateHiredNotification($appliedJob));
                
                // Also send form completion notification
                Log::info('ApplicationStatusChanged: Sending form completion notification to user ID: ' . $user->id);
                $user->notify(new CandidateHiredFormNotification($appliedJob->job));
            }

        } catch (\Exception $e) {
            Log::error('ApplicationStatusChanged: Error sending notification - ' . $e->getMessage());
            Log::error('ApplicationStatusChanged: Stack trace - ' . $e->getTraceAsString());
        }
    }
}
