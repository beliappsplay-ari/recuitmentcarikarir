<?php

namespace App\Http\Traits;

use App\Models\ApplicationGroup;
use App\Models\AppliedJob;
use App\Models\Job;
use App\Events\ApplicationStatusChanged;
use Illuminate\Http\Request;

trait HasCompanyApplication
{
    /**
     * Company job application sync
     *
     * @return Response
     */
    public function applicationsSync(Request $request)
    {
        $this->validate(request(), [
            'applicationGroups' => ['required', 'array'],
        ]);

        foreach ($request->applicationGroups as $applicationGroup) {
            foreach ($applicationGroup['applications'] as $i => $application) {
                $order = $i + 1;

                if ($application['application_group_id'] !== $applicationGroup['id'] || $application['order'] != $order) {
                    $applications = AppliedJob::with(['candidate.user', 'job.company', 'applicationGroup'])
                        ->where('id', $application['id'])
                        ->where('application_group_id', $application['application_group_id'])
                        ->first();

                    if ($applications) {
                        // Get old status before update
                        $oldStatus = $applications->applicationGroup;
                        
                        // Update application
                        $applications->update([
                            'order' => $order,
                            'application_group_id' => $applicationGroup['id'],
                        ]);

                        // Get new status after update
                        $newStatus = ApplicationGroup::find($applicationGroup['id']);

                        // Send notification only if status actually changed
                        if ($oldStatus && $newStatus && $oldStatus->id !== $newStatus->id) {
                            // Fire event for notification
                            event(new ApplicationStatusChanged($applications, $newStatus, $oldStatus));
                        }
                    }
                }
            }
        }

        // Return applications for the appropriate user type
        if (isAdmin()) {
            // Admin can access all application groups
            return \App\Models\ApplicationGroup::with(['applications' => function ($query) {
                $query->with(['candidate' => function ($query) {
                    return $query->select('id', 'user_id', 'profession_id', 'experience_id', 'education_id')
                        ->with('profession', 'education:id', 'experience:id', 'user:id,name,username,image');
                }]);
            }])->get();
        } else {
            // Company can only access their own application groups
            return $request->user()
                ->company
                ->applicationGroups()
                ->with(['applications' => function ($query) {
                    $query->with(['candidate' => function ($query) {
                        return $query->select('id', 'user_id', 'profession_id', 'experience_id', 'education_id')
                            ->with('profession', 'education:id', 'experience:id', 'user:id,name,username,image');
                    }]);
                }])
                ->get();
        }
    }

    /**
     * Company job application page
     *
     * @return Response
     */
    public function jobApplications(Request $request)
    {
        $query = null;
        
        // If admin, can access all applications
        if (isAdmin()) {
            $query = \App\Models\ApplicationGroup::query()
                ->with(['applications' => function ($q) use ($request) {
                    $q->where('job_id', $request->job)->with(['candidate' => function ($query) {
                        return $query->select('id', 'user_id', 'profession_id', 'experience_id', 'education_id')
                            ->with('profession', 'education:id', 'experience:id', 'user:id,name,username,image');
                    }]);
                }]);
        } else {
            // Company can only access their own applications
            $query = auth()->user()
                ->company
                ->applicationGroups()
                ->with(['applications' => function ($query) use ($request) {
                    $query->where('job_id', $request->job)->with(['candidate' => function ($query) {
                        return $query->select('id', 'user_id', 'profession_id', 'experience_id', 'education_id')
                            ->with('profession', 'education:id', 'experience:id', 'user:id,name,username,image');
                    }]);
                }]);
        }
        
        $application_groups = $query->get();

        $job = Job::findOrFail($request->job, ['id', 'title', 'company_id']);
        
        // Admin can access all jobs, company can only access their own
        if (!isAdmin()) {
            $company = currentCompany();
            abort_if(!$company || $company->id != $job->company_id, 404);
        }

        return view('frontend.pages.company.mycandidates', compact('application_groups', 'job'));
    }

    /**
     * Application Column Store
     *
     * @return \Illuminate\Http\Response
     */
    public function applicationColumnStore(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);

        ApplicationGroup::create([
            'company_id' => auth()->user()->company->id,
            'name' => $request->name,
        ]);

        flashSuccess(__('group_created_successfully'));

        return response()->json(['success' => true]);
    }

    /**
     * Application Column Update
     *
     * @return \Illuminate\Http\Response
     */
    public function applicationColumnUpdate(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);

        ApplicationGroup::find($request->id)->update([
            'name' => $request->name,
        ]);

        flashSuccess(__('group_updated_successfully'));

        return response()->json(['success' => true]);
    }

    /**
     * Application Column Delete
     *
     * @return \Illuminate\Http\Response
     */
    public function applicationColumnDelete(ApplicationGroup $group)
    {
        if ($group->is_deleteable) {
            $new_group = ApplicationGroup::where('company_id', auth()->user()->company->id)
                ->where('id', '!=', $group->id)
                ->where('is_deleteable', false)
                ->first();

            if ($new_group) {
                $group->applications()->update([
                    'application_group_id' => $new_group->id,
                ]);
            }

            $group->delete();

            response()->json(['success' => true, 'message' => __('group_deleted_successfully')]);
        }

        response()->json(['success' => false, 'message' => __('group_is_not_deletable')]);
    }

    /**
     * Company Delete Applications
     *
     * @return \Illuminate\Http\Response
     */
    public function destroyApplication(Job $job, Request $request)
    {
        $job->appliedJobs()->detach($request->candidate_id);

        flashSuccess(__('application_removed_from_our_system'));

        return back();
    }
}
