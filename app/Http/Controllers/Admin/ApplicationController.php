<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\HasCompanyApplication;
use App\Models\Job;
use App\Models\ApplicationGroup;
use App\Models\AppliedJob;
use App\Events\ApplicationStatusChanged;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    use HasCompanyApplication;

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_if(!userCan('job.view'), 403);
            return $next($request);
        });
    }

    /**
     * Display a listing of all jobs with their application counts.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Job::with(['company:id,name', 'appliedJobs'])
            ->withCount('appliedJobs');

        // Apply filters
        if ($request->has('search') && $request->search) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhereHas('company', function($q) use ($request) {
                      $q->where('name', 'like', '%' . $request->search . '%');
                  });
        }

        if ($request->has('company') && $request->company) {
            $query->where('company_id', $request->company);
        }

        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        $jobs = $query->latest()->paginate(15);

        // Get companies for filter
        $companies = \App\Models\Company::select('id', 'name')->get();

        return view('backend.applications.index', compact('jobs', 'companies'));
    }

    /**
     * Show applications for a specific job.
     *
     * @param  int  $job
     * @return \Illuminate\Http\Response
     */
    public function show($job)
    {
        $job = Job::with('company:id,name')->findOrFail($job);

        // For admin, we need to get the application groups of the company that owns this job
        // AND any default/global application groups that might be used
        $companyId = $job->company_id;
        
        // Get application groups from the job's company
        $application_groups = ApplicationGroup::where('company_id', $companyId)
            ->with(['applications' => function ($query) use ($job) {
                $query->where('job_id', $job->id)->with(['candidate' => function ($query) {
                    return $query->select('id', 'user_id', 'profession_id', 'experience_id', 'education_id')
                        ->with('profession', 'education:id', 'experience:id', 'user:id,name,username,image');
                }, 'resume']);
            }])->get();

        // If there are no application groups for this company, create default ones
        if ($application_groups->isEmpty()) {
            $this->createDefaultApplicationGroups($companyId);
            
            // Reload the application groups
            $application_groups = ApplicationGroup::where('company_id', $companyId)
                ->with(['applications' => function ($query) use ($job) {
                    $query->where('job_id', $job->id)->with(['candidate' => function ($query) {
                        return $query->select('id', 'user_id', 'profession_id', 'experience_id', 'education_id')
                            ->with('profession', 'education:id', 'experience:id', 'user:id,name,username,image');
                    }, 'resume']);
                }])->get();
        }

        // Ensure all applications for this job are assigned to appropriate groups
        $this->ensureApplicationsHaveGroups($job->id, $companyId, $application_groups);

        // Reload to get the updated data
        $application_groups = ApplicationGroup::where('company_id', $companyId)
            ->with(['applications' => function ($query) use ($job) {
                $query->where('job_id', $job->id)->with(['candidate' => function ($query) {
                    return $query->select('id', 'user_id', 'profession_id', 'experience_id', 'education_id')
                        ->with('profession', 'education:id', 'experience:id', 'user:id,name,username,image');
                }, 'resume']);
            }])->orderBy('order')->get();

        return view('backend.applications.show', compact('application_groups', 'job'));
    }

    /**
     * Create default application groups for a company
     */
    private function createDefaultApplicationGroups($companyId)
    {
        $defaultGroups = [
            ['name' => 'Applied', 'order' => 1, 'is_deleteable' => false],
            ['name' => 'Screening', 'order' => 2, 'is_deleteable' => true],
            ['name' => 'Interview', 'order' => 3, 'is_deleteable' => true],
            ['name' => 'Final Review', 'order' => 4, 'is_deleteable' => true],
            ['name' => 'Hired', 'order' => 5, 'is_deleteable' => false],
            ['name' => 'Rejected', 'order' => 6, 'is_deleteable' => false],
        ];

        foreach ($defaultGroups as $group) {
            ApplicationGroup::create([
                'company_id' => $companyId,
                'name' => $group['name'],
                'order' => $group['order'],
                'is_deleteable' => $group['is_deleteable'],
            ]);
        }
    }

    /**
     * Ensure all applications for a job are assigned to appropriate groups
     */
    private function ensureApplicationsHaveGroups($jobId, $companyId, $applicationGroups)
    {
        $defaultGroup = $applicationGroups->where('name', 'Applied')->first();
        if (!$defaultGroup) {
            $defaultGroup = $applicationGroups->first();
        }

        if ($defaultGroup) {
            // Find applications without proper group assignment
            AppliedJob::where('job_id', $jobId)
                ->whereNull('application_group_id')
                ->update(['application_group_id' => $defaultGroup->id]);
        }
    }

    /**
     * Admin version of applications sync - allows admin to manage all applications
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function sync(Request $request)
    {
        $this->validate($request, [
            'applicationGroups' => ['required', 'array'],
        ]);

        \Log::info('Admin Application Sync Request:', [
            'applicationGroups' => $request->applicationGroups,
            'job_id' => $request->job_id ?? 'not provided'
        ]);

        foreach ($request->applicationGroups as $applicationGroup) {
            foreach ($applicationGroup['applications'] as $i => $application) {
                $order = $i + 1;

                // Find the application
                $appliedJob = AppliedJob::with(['candidate.user', 'job.company', 'applicationGroup'])
                    ->where('id', $application['id'])
                    ->first();

                if ($appliedJob) {
                    \Log::info('Found application to update:', [
                        'application_id' => $appliedJob->id,
                        'current_group_id' => $appliedJob->application_group_id,
                        'new_group_id' => $applicationGroup['id']
                    ]);
                    
                    // Get old status before update
                    $oldStatus = $appliedJob->applicationGroup;
                    
                    // Check if we need to update
                    $needsUpdate = false;
                    
                    if ($appliedJob->application_group_id != $applicationGroup['id']) {
                        $needsUpdate = true;
                    }
                    
                    if (isset($application['order']) && $appliedJob->order != $order) {
                        $needsUpdate = true;
                    }
                    
                    if ($needsUpdate) {
                        // Update application
                        $updateData = [
                            'application_group_id' => $applicationGroup['id'],
                        ];
                        
                        // Only update order if it's provided and different
                        if (isset($application['order'])) {
                            $updateData['order'] = $order;
                        }
                        
                        \Log::info('Updating application with data:', $updateData);
                        
                        $appliedJob->update($updateData);

                        \Log::info('Application updated successfully. New group_id:', [
                            'application_id' => $appliedJob->id,
                            'new_application_group_id' => $appliedJob->fresh()->application_group_id
                        ]);

                        // Get new status after update
                        $newStatus = ApplicationGroup::find($applicationGroup['id']);

                        // Send notification only if status actually changed
                        if ($oldStatus && $newStatus && $oldStatus->id !== $newStatus->id) {
                            // Fire event for notification
                            event(new ApplicationStatusChanged($appliedJob, $newStatus, $oldStatus));
                        }
                    } else {
                        \Log::info('No update needed for application:', ['application_id' => $appliedJob->id]);
                    }
                } else {
                    \Log::warning('Application not found:', ['application_id' => $application['id']]);
                }
            }
        }

        // Return application groups for the specific job if job_id is provided
        if ($request->has('job_id')) {
            $job = Job::findOrFail($request->job_id);
            $companyId = $job->company_id;
            
            return ApplicationGroup::where('company_id', $companyId)
                ->with(['applications' => function ($query) use ($request) {
                    $query->where('job_id', $request->job_id)->with(['candidate' => function ($query) {
                        return $query->select('id', 'user_id', 'profession_id', 'experience_id', 'education_id')
                            ->with('profession', 'education:id', 'experience:id', 'user:id,name,username,image');
                    }]);
                }])->orderBy('order')->get();
        }

        // Return all application groups for admin if no specific job
        return ApplicationGroup::with(['applications' => function ($query) {
            $query->with(['candidate' => function ($query) {
                return $query->select('id', 'user_id', 'profession_id', 'experience_id', 'education_id')
                    ->with('profession', 'education:id', 'experience:id', 'user:id,name,username,image');
            }]);
        }])->get();
    }

    /**
     * Update single application stage - simpler method for dropdown updates
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function updateStage(Request $request)
    {
        $this->validate($request, [
            'application_id' => 'required|integer',
            'stage_id' => 'required|integer',
        ]);

        \Log::info('Update Stage Request:', [
            'application_id' => $request->application_id,
            'stage_id' => $request->stage_id
        ]);

        // Find the application
        $appliedJob = AppliedJob::with(['candidate.user', 'job.company', 'applicationGroup'])
            ->where('id', $request->application_id)
            ->first();

        if (!$appliedJob) {
            \Log::error('Application not found:', ['application_id' => $request->application_id]);
            return response()->json([
                'success' => false,
                'message' => 'Application not found'
            ], 404);
        }

        // Verify the new stage exists
        $newStage = ApplicationGroup::find($request->stage_id);
        if (!$newStage) {
            \Log::error('Application Group not found:', ['stage_id' => $request->stage_id]);
            return response()->json([
                'success' => false,
                'message' => 'Stage not found'
            ], 404);
        }

        // Check if admin can access this application (through job company check)
        if (!isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        \Log::info('Current application state:', [
            'application_id' => $appliedJob->id,
            'current_group_id' => $appliedJob->application_group_id,
            'new_group_id' => $request->stage_id
        ]);

        // Get old status before update
        $oldStatus = $appliedJob->applicationGroup;
        
        // Update the application stage
        $appliedJob->update([
            'application_group_id' => $request->stage_id,
        ]);

        // Force database to flush and reload to get fresh data
        \DB::connection()->getPdo()->exec('COMMIT');
        $appliedJob = $appliedJob->fresh();
        
        \Log::info('Application updated:', [
            'application_id' => $appliedJob->id,
            'updated_group_id' => $appliedJob->application_group_id
        ]);

        // Double check by direct query
        $directCheck = \DB::table('applied_jobs')
            ->where('id', $appliedJob->id)
            ->first();
        
        \Log::info('Direct database check:', [
            'application_id' => $directCheck->id ?? 'not found',
            'group_id_from_direct_query' => $directCheck->application_group_id ?? 'null'
        ]);

        // Send notification only if status actually changed
        if ($oldStatus && $newStage && $oldStatus->id !== $newStage->id) {
            // Fire event for notification
            event(new ApplicationStatusChanged($appliedJob, $newStage, $oldStatus));
        }

        return response()->json([
            'success' => true,
            'message' => 'Application stage updated successfully',
            'data' => [
                'application_id' => $appliedJob->id,
                'new_stage_id' => $appliedJob->application_group_id,
                'new_stage_name' => $newStage->name
            ]
        ]);
    }

    /**
     * Get candidate details via AJAX
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function candidateDetails(Request $request)
    {
        $candidate = \App\Models\Candidate::with([
            'user:id,name,email,username,image',
            'contactInfo',
            'experiences',
            'educations',
            'skills',
            'languages'
        ])->findOrFail($request->candidate_id);

        return response()->json($candidate);
    }
}