<?php

namespace App\Services\Website\Company;

class CompanyPromoteJobService
{
    /**
     * Promote job - DISABLED (Plan system removed)
     */
    public function execute($request, $jobCreated): mixed
    {
        // DISABLED: Plan system removed - all jobs can be promoted
        
        if (! auth('user')->check() || authUser()->role != 'company') {
            return abort(403);
        }

        $setting = loadSetting();

        if ($request->badge == 'featured') {
            // No plan limits - feature directly
            $featured_days = $setting->featured_job_days > 0 ? now()->addDays($setting->featured_job_days)->format('Y-m-d') : null;

            $jobCreated->update([
                'featured' => 1,
                'highlight' => 0,
                'featured_until' => $featured_days,
                'highlight_until' => null,
            ]);
        } else {
            // No plan limits - highlight directly
            $highlight_days = $setting->highlight_job_days > 0 ? now()->addDays($setting->highlight_job_days)->format('Y-m-d') : null;

            $jobCreated->update([
                'featured' => 0,
                'highlight' => 1,
                'highlight_until' => $highlight_days,
                'featured_until' => null,
            ]);
        }

        return $jobCreated;
    }
}
