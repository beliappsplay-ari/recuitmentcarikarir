<?php

namespace App\Observers;

use App\Models\Job;

class JobObserver
{
    /**
     * Handle the Job "creating" event.
     */
    public function creating(Job $job): void
    {
        // Ensure company_name is set when creating a job
        if (!$job->company_name && $job->company) {
            $job->company_name = $job->company->name;
        }
    }

    /**
     * Handle the Job "updating" event.
     */
    public function updating(Job $job): void
    {
        // Ensure company_name is updated if company relationship changes
        if ($job->isDirty('company_id') && $job->company) {
            $job->company_name = $job->company->name;
        }
    }

    /**
     * Handle the Job "deleted" event.
     */
    public function deleted(Job $job): void
    {
        //
    }

    /**
     * Handle the Job "restored" event.
     */
    public function restored(Job $job): void
    {
        //
    }

    /**
     * Handle the Job "force deleted" event.
     */
    public function forceDeleted(Job $job): void
    {
        //
    }
}
