<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Http\Requests\JobCreateRequest;
use App\Http\Traits\HasCompanyApplication;
use App\Http\Traits\JobAble;
use App\Models\Benefit;
use App\Models\Candidate;
use App\Models\cms;
use App\Models\CompanyBookmarkCategory;
use App\Models\CompanyQuestion;
use App\Models\Education;
use App\Models\Experience;
use App\Models\IndustryType;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\JobRole;
use App\Models\JobType;
use App\Models\OrganizationType;
use App\Models\SalaryType;
use App\Models\Skill;
use App\Models\Tag;
use App\Models\TeamSize;
use App\Models\User;
// DISABLED: UserPlan model removed with plan system
// use App\Models\UserPlan;
use App\Models\AppliedJob;
use App\Notifications\Website\Company\CandidateBookmarkNotification;
use Illuminate\Support\Facades\Mail;
use App\Events\ApplicationStatusChanged;
use App\Services\Website\Company\CompanyAccountProgressService;
use App\Services\Website\Company\CompanyPromoteJobService;
use App\Services\Website\Company\CompanySettingUpdateService;
use App\Services\Website\Company\CompanyStoreService;
use App\Services\Website\Company\CompanyUpdateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Modules\Currency\Entities\Currency;
use Modules\Location\Entities\Country;
use GuzzleHttp\Client;
use PDF;

class CompanyController extends Controller
{
    use HasCompanyApplication, JobAble;


    public function __construct()
    {
        $this->middleware('access_limitation')->only([
            'settingUpdateInformation',
        ]);
    }

    /**
     * Company Dashboard
     *
     * @return Response
     */
    public function dashboard()
    {
        try {
            // DISABLED: UserPlan functionality removed
            // $data['userplan'] = UserPlan::with('plan')
            //     ->companyData()
            //     ->firstOrFail();
            $data['userplan'] = null; // Plan functionality disabled
            $data['openJobCount'] = auth()
                ->user()
                ->company->jobs()
                ->active()
                ->count();
            $data['pendingJobCount'] = auth()
                ->user()
                ->company->jobs()
                ->pending()
                ->count();

            // Recent 4 Jobs
            $data['recentJobs'] = auth()
                ->user()
                ->company->jobs()
                ->latest()
                ->take(4)
                ->with('company.user', 'job_type')
                ->withCount('appliedJobs')
                ->get();
            $data['savedCandidates'] = auth()
                ->user()
                ->company->bookmarkCandidates()
                ->count();

            return view('frontend.pages.company.dashboard', $data);
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Company my jobs
     *
     * @return Response
     */
    public function myjobs(Request $request)
    {
        try {
            $query = currentCompany()
                ->jobs()
                ->withCount('appliedJobs')
                ->withoutEdited();

            // status search
            if ($request->has('status') && $request->status != null) {
                $query->where('status', $request->status);
            }

            // status search
            if ($request->has('apply_on') && $request->apply_on != null) {
                $query->where('apply_on', $request->apply_on);
            }

            // project filter
            if ($request->has('project_id') && $request->project_id != null) {
                $query->where('project_id', $request->project_id);
            }

            $myJobs = $query
                ->with(['job_type:id,name', 'project:id,name'])
                ->latest()
                ->paginate(12)
                ->withQueryString();

            foreach ($myJobs as $job) {
                if ($job->days_remaining < 1) {
                    $job->update([
                        'status' => 'expired',
                        'deadline' => null,
                    ]);
                }
            }

            // Get projects for filter dropdown
            $projects = \App\Models\Project::active()->orderBy('name')->get();

            return view('frontend.pages.company.myjobs', compact('myJobs', 'projects'));
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Company Edited Pending job list
     *
     * @Return response
     */
    public function pendingEditedJobs()
    {
        try {
            if (setting('edited_job_auto_approved')) {
                abort(404);
            }

            $query = currentCompany()
                ->jobs()
                ->withCount('appliedJobs')
                ->edited();

            $myJobs = $query
                ->with('job_type:id,name')
                ->paginate(12)
                ->withQueryString();

            foreach ($myJobs as $job) {
                if ($job->days_remaining < 1) {
                    $job->update([
                        'status' => 'expired',
                        'deadline' => null,
                    ]);
                }
            }

            return view('frontend.pages.company.edited-jobs', compact('myJobs'));
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Company all notifications
     *
     * @return Response
     */
    public function allNotification()
    {
        try {
            $notifications = auth()
                ->user()
                ->notifications()
                ->paginate(20);

            return view('frontend.pages.company.all-notifications', compact('notifications'));
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Company payperjob
     *
     * @return Response
     */
    public function payPerJob()
    {
        try {
            if (!setting('per_job_active')) {
                abort(404);
            }

            $data['jobCategories'] = JobCategory::all()->sortBy('name');
            $data['roles'] = JobRole::all()->sortBy('name');
            $data['experiences'] = Experience::all();
            $data['educations'] = Education::all();
            $data['job_types'] = JobType::all();
            $data['salary_types'] = SalaryType::all();
            $data['tags'] = Tag::all()->sortBy('name');
            $data['setting'] = loadSetting();
            $all_benefits = Benefit::all()->sortBy('name');
            $data['questions'] = currentCompany()
                ->questions()
                ->where('reuse', true)
                ->get();
            $non_company_benefits = $all_benefits->whereNull('company_id');
            $company_benefits = $all_benefits->where('company_id', currentCompany()->id);
            $data['benefits'] = $non_company_benefits->merge($company_benefits);

            return view('frontend.pages.company.pay-per-job', $data);
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Company payperjob store
     *
     * @return Response
     */
    public function storePayPerJob(JobCreateRequest $request)
    {
        try {

            $location = session()->get('location');
            if (!$location) {
                $request->validate([
                    'location' => 'required',
                ]);
            }

            if ($request->apply_on === 'custom_url') {
                $request->validate([
                    'apply_url' => 'required|url',
                ]);
            }
            if ($request->apply_on === 'email') {
                $request->validate([
                    'apply_email' => 'required|email',
                ]);
            }

            session(['job_total_amount' => $request->total_price_perjob]);
            session(['job_request' => $request->all()]);

            return redirect()->route('company.payperjob.payment');
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Company payperjob payment
     *
     * @return Response
     */
    public function payPerJobPayment()
    {
        try {
            abort_if(auth('user')->check() && authUser()->role == 'candidate', 404);

            // session data storing
            $job_total_amount = session('job_total_amount') ?? 100;
            session(['job_payment_type' => 'per_job']);

            if ($job_total_amount < 1) {
                session(['payperjob_code' => uniqid()]);

                return to_route('purchase.zero.pricing.job', session('payperjob_code'));
            }

            // Payment removed - job posting is now free
            // session(['stripe_amount' => currencyConversion($job_total_amount) * 100]);
            // session(['razor_amount' => currencyConversion($job_total_amount, 'INR', 1) * 100]);
            // session(['ssl_amount' => currencyConversion($job_total_amount, 'BDT', 1)]);

            // $payment_setting = PaymentSetting::first();
            // $manual_payments = ManualPayment::whereStatus(1)->get();

            // midtrans snap token - removed
            // if (config('diangraha.midtrans_active') && config('diangraha.midtrans_merchat_id') && config('diangraha.midtrans_client_key') && config('diangraha.midtrans_server_key')) {
            //     $usd = $job_total_amount;
            //     $checkCurrency = Currency::where('code', 'IDR')->first();
            //     if ($usd && $checkCurrency) {
            //         $fromRate = Currency::whereCode(config('diangraha.currency'))->first()->rate;
            //         $toRate = $checkCurrency->rate;
            //         $rate = $fromRate / $toRate;
            //         $amount = round($usd / $rate, 2);
            //     }

            //     $order['order_no'] = uniqid();
            //     $order['total_price'] = $amount;

            // Payment removed - directly redirect to job creation
            return redirect()->route('company.job.create');
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Company create job page
     *
     * @return Response
     */
    public function createJob()
    {
        try {
            // DISABLED: Plan limit checking removed
            // Check if user has reached the job limit
            // storePlanInformation();
            // $userPlan = session('user_plan');

            // if ((int) $userPlan->job_limit < 1) {
            //     session()->flash('error', __('you_have_reached_your_plan_limit_please_upgrade_your_plan'));
            //     return redirect()->route('company.plan');
            // }

            $data['jobCategories'] = JobCategory::all()->sortBy('name');
            $data['roles'] = JobRole::all()->sortBy('name');
            $data['experiences'] = Experience::all();
            $data['educations'] = Education::all();
            $data['job_types'] = JobType::all();
            $data['salary_types'] = SalaryType::all();
            $data['tags'] = Tag::all()->sortBy('name');
            $data['setting'] = loadSetting();
            $all_benefits = Benefit::all()->sortBy('name');
            $data['questions'] = Auth::user()
                ->company->questions()
                ->where('reuse', true)
                ->get();
            $non_company_benefits = $all_benefits->whereNull('company_id');
            $company_benefits = $all_benefits->where('company_id', currentCompany()->id);
            $data['benefits'] = $non_company_benefits->merge($company_benefits);
            $data['skills'] = Skill::all()->sortBy('name');
            $data['projects'] = \App\Models\Project::active()->orderBy('name')->get();

            return view('frontend.pages.company.postjob', $data);
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Company store job
     *
     * @return Response
     */
    public function storeJob(JobCreateRequest $request)
    {
        try {
            $jobCreated = (new CompanyStoreService())->execute($request);

            flashSuccess(__('job_created_successfully'));

            return redirect()->route('company.job.promote.show', $jobCreated->slug);
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Company create job image only
     */
    public function createJobImage()
    {
        try {
            return view('frontend.pages.company.postjob-image');
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Company store job image only
     */
    public function storeJobImage(Request $request)
    {
        try {
            // Validate only image
            $request->validate([
                'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            // Handle image upload
            $imagePath = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $imagePath = 'uploads/jobs/' . $imageName;
                
                // Create directory if it doesn't exist
                $uploadPath = public_path('uploads/jobs');
                if (!file_exists($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                
                $image->move($uploadPath, $imageName);
            }

            // Get default IDs to ensure database constraints are met
            $defaultCategory = \App\Models\JobCategory::first();
            $defaultRole = \App\Models\JobRole::first();
            $defaultEducation = \App\Models\Education::first();
            $defaultExperience = \App\Models\Experience::first();
            $defaultJobType = \App\Models\JobType::first();
            $defaultSalaryType = \App\Models\SalaryType::first();

            // Create job with minimal data
            $jobCreated = Job::create([
                'title' => 'Job Opportunity',
                'image' => $imagePath,
                'company_id' => currentCompany()->id,
                'company_name' => currentCompany()->name,
                'category_id' => $defaultCategory ? $defaultCategory->id : 1,
                'role_id' => $defaultRole ? $defaultRole->id : 1,
                'education_id' => $defaultEducation ? $defaultEducation->id : null,
                'experience_id' => $defaultExperience ? $defaultExperience->id : null,
                'job_type_id' => $defaultJobType ? $defaultJobType->id : null,
                'salary_type_id' => $defaultSalaryType ? $defaultSalaryType->id : 1,
                'salary_mode' => 'range',
                'min_salary' => 50,
                'max_salary' => 100,
                'vacancies' => 1,
                'deadline' => now()->addDays(setting('job_deadline_expiration_limit')),
                'apply_on' => 'app',
                'description' => 'Job description will be updated soon.',
                'status' => setting('job_auto_approved') ? 'active' : 'pending',
            ]);

            // Update location data (country, address) - this is crucial for job filtering
            updateMap($jobCreated);
            
            // If updateMap didn't set country (no session location), set default country from settings
            if (empty($jobCreated->country)) {
                $setting = loadSetting();
                if ($setting->app_country_type == 'single_base' && $setting->app_country) {
                    $country = Country::find($setting->app_country);
                    if ($country) {
                        $jobCreated->update([
                            'country' => $country->name,
                            'address' => \Illuminate\Support\Str::slug($country->name),
                        ]);
                    }
                }
            }

            flashSuccess(__('job_created_successfully'));

            return redirect()->route('company.myjob');
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * job edit
     *
     * @return Response
     */
    public function editJob(Job $job)
    {
        try {
            $data['jobCategories'] = JobCategory::all()->sortBy('name');
            $data['roles'] = JobRole::all()->sortBy('name');
            $data['experiences'] = Experience::all();
            $data['educations'] = Education::all();
            $data['job_types'] = JobType::all();
            $data['salary_types'] = SalaryType::all();
            $data['tags'] = Tag::all()->sortBy('name');
            $data['start_day'] = $job->created_at->diffInDays();
            $data['end_day'] = $data['start_day'] + setting('job_deadline_expiration_limit');
            $data['skills'] = Skill::all()->sortBy('name');
            $job->load('tags', 'benefits');
            $data['job'] = $job;

            $all_benefits = Benefit::all()->sortBy('name');
            $non_company_benefits = $all_benefits->whereNull('company_id');
            $company_benefits = $all_benefits->where('company_id', currentCompany()->id);
            $data['benefits'] = $non_company_benefits->merge($company_benefits);
            $data['questions'] = Auth::user()
                ->company->questions()
                ->where('reuse', true)
                ->get();
            $data['projects'] = \App\Models\Project::active()->orderBy('name')->get();

            return view('frontend.pages.company.editjob', $data);
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * job update
     *
     * @return Response
     */
    public function updateJob(JobCreateRequest $request, Job $job)
    {
        try {
            (new CompanyUpdateService())->execute($request, $job);

            return redirect()->route('company.myjob');
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Show promote job page
     *
     * @return Response
     */
    public function showPromoteJob(Job $job)
    {
        try {
            return view('frontend.pages.company.job-created-success', [
                'jobCreated' => $job,
            ]);
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Company promote job page
     *
     * @return Response
     */
    public function jobPromote(Job $job)
    {
        try {
            if (!auth('user')->check() || authUser()->role != 'company') {
                return abort(403);
            }

            return view('frontend.pages.company.promote-job', [
                'jobCreated' => $job,
            ]);
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Company promote job
     *
     * @return Response
     */
    public function promoteJob(Request $request, Job $jobCreated)
    {
        try {
            (new CompanyPromoteJobService())->execute($request, $jobCreated);

            flashSuccess(__('job_promote_successfully'));

            return redirect()->route('website.job.details', $jobCreated->slug);
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Company bookmark candidate page
     *
     * @return Response
     */
    public function bookmarks(Request $request)
    {
        try {
            $query = currentCompany()->bookmarkCandidates();

            if ($request->category != 'all' && $request->has('category') && $request->category != null) {
                $query->wherePivot('category_id', $request->category);
            }

            $bookmarks = $query
                ->with('profession')
                ->paginate(12)
                ->withQueryString();
            $categories = CompanyBookmarkCategory::where('company_id', currentCompanyId())->get();

            return view('frontend.pages.company.bookmark', compact('bookmarks', 'categories'));
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Company bookmark candidate
     *
     * @return Response
     */

     public function hires()
    {
        $hiredCandidates = Candidate::whereHas('appliedJobModels', function ($query) {
            $query->where('application_group_id', 5);
        })
        ->with([
            'user', 
            'appliedJobModels.job.project',
            'appliedJobModels' => function($query) {
                $query->where('application_group_id', 5);
            }
        ])
        ->get()
        ->map(function($candidate) {
            // Add form completion status to each candidate
            $candidate->form_completed = $candidate->user->employee_form_completed ?? false;
            $candidate->documents_uploaded = $candidate->user->documents_uploaded ?? false;
            $candidate->ready_for_assignment = $candidate->user->ready_for_assignment ?? false;
            $candidate->uploaded_documents = $candidate->user->uploaded_documents ? json_decode($candidate->user->uploaded_documents, true) : [];
            
            // Properly handle the timestamp
            $formCompletedAt = $candidate->user->employee_form_completed_at;
            if ($formCompletedAt) {
                // If it's already a Carbon instance, use it; otherwise parse it
                $candidate->form_completed_at = $formCompletedAt instanceof \Carbon\Carbon 
                    ? $formCompletedAt 
                    : \Carbon\Carbon::parse($formCompletedAt);
            } else {
                $candidate->form_completed_at = null;
            }
            
            return $candidate;
        });

        return view('frontend.pages.company.hire', compact('hiredCandidates'));
    }

    public function hireCandidate(Request $request)
    {
        \Log::info('=== HIRE CANDIDATE METHOD CALLED ===');
        \Log::info('Request method:', [$request->method()]);
        \Log::info('Request URL:', [$request->url()]);
        \Log::info('Request headers:', $request->headers->all());
        \Log::info('Request input:', $request->all());
        \Log::info('Auth user:', [auth()->user()->id ?? 'no auth']);
        
        try {
            \Log::info('Starting validation...');
            
            $request->validate([
                'candidate_id' => 'required|exists:candidates,id',
                'job_id' => 'required|exists:jobs,id'
            ]);
            
            \Log::info('Validation passed');
            
            $candidate = Candidate::with('user')->findOrFail($request->candidate_id);
            $job = Job::with('project')->findOrFail($request->job_id);
            
            \Log::info('Candidate found:', ['user_id' => $candidate->user->id, 'name' => $candidate->user->name]);
            \Log::info('Job found:', ['job_id' => $job->id, 'project_id' => $job->project_id]);
            
            if (!$candidate->user) {
                \Log::error('Candidate user not found');
                return response()->json([
                    'success' => false,
                    'message' => 'Candidate user not found'
                ]);
            }
            
            // Update project_id if job has a project
            if ($job->project_id) {
                \Log::info('Job has project, updating user project_id...');
                
                $updated = $candidate->user->update(['project_id' => $job->project_id]);
                
                \Log::info('Update result:', ['updated' => $updated, 'new_project_id' => $job->project_id]);
                \Log::info('User after update:', ['project_id' => $candidate->user->fresh()->project_id]);
                
                // Send notifications and emails
                try {
                    \Log::info('Sending notifications and emails...');
                    
                    // Send notification to candidate
                    $candidateNotification = new \App\Notifications\Website\Candidate\ProjectAssignedNotification($job->project, $job);
                    $candidate->user->notify($candidateNotification);
                    \Log::info('Candidate notification sent successfully');
                    
                    // Send notification to company
                    $company = auth()->user(); // Company user who performed the assignment
                    $companyNotification = new \App\Notifications\Website\Company\CandidateAssignedNotification($candidate, $job->project, $job);
                    $company->notify($companyNotification);
                    \Log::info('Company notification sent successfully');
                    
                    // Send email to candidate
                    \Mail::to($candidate->user->email)->send(new \App\Mail\CandidateAssignedMail($candidate->user, $job->project, $job));
                    \Log::info('Email sent to candidate: ' . $candidate->user->email);
                    
                    // Send email to company
                    \Mail::to($company->email)->send(new \App\Mail\CompanyAssignmentConfirmationMail($company, $candidate->user, $job->project, $job));
                    \Log::info('Email sent to company: ' . $company->email);
                    
                } catch (\Exception $e) {
                    \Log::error('Notification/Email failed:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
                }
            }
            
            // Send employee data to external API (regardless of project assignment)
            try {
                \Log::info('Updating candidate employee status...');
                
                // Update assignment status
                $candidate->user->update([
                    'project_id' => $job->project_id ?? $candidate->user->project_id,
                    'ready_for_assignment' => true,
                    'assignment_date' => now(),
                    'assigned_by_company_id' => auth()->id()
                ]);
                
                \Log::info('Candidate status updated successfully');
                
                // Send employee data to external API
                \Log::info('Sending employee data to external API...');
                $user = $candidate->user->fresh();
                
                // Get uploaded documents
                $uploadedFiles = $user->uploaded_documents ? json_decode($user->uploaded_documents, true) : [];
                
                // Get project name (from job or user's existing project)
                $projectName = null;
                if ($job->project_id && $job->project) {
                    $projectName = $job->project->name;
                } elseif ($user->project_id && $user->project) {
                    $projectName = $user->project->name;
                }
                
                $client = new \GuzzleHttp\Client();
                $apiResponse = $client->request('POST', env('API_URL').'employee/create', [
                    'headers' => ['X-Client' => '7324bsfdsdf*&Uhdj*435JgJHJJjhhdf&^!@'],
                    'form_params' => [
                        // Employee basic fields
                        'empno' => $user->empno,
                        'image' => $uploadedFiles['photo_file'] ?? null,
                        'project' => $projectName,
                        
                        // Personal data fields
                        'first_name' => $user->first_name ?? $user->name,
                        'last_name' => $user->last_name ?? '',
                        'birthday' => $user->date_of_birth,
                        'birthday_place' => $user->place_of_birth,
                        'sex' => $user->sex ? strtolower($user->sex) : null,
                        'religion' => $user->religion,
                        'marital_status' => $user->marital_status,
                        'nationality' => $user->nationality,
                        'permanent_address' => $user->permanent_address,
                        'permanent_city' => $user->permanent_city,
                        'correspondence_address' => $user->correspondence_address,
                        'correspondence_city' => $user->correspondence_city,
                        'handphone' => $user->telephone_no,
                        'ktp' => $user->ktp,
                        'passport' => $user->passport ?? '',
                        'npwp' => $user->npwp_no,
                        'jamsostek' => $user->jamsostek_no,
                        'tax' => $user->tax ?? '',
                        'email' => $user->email,
                        
                        // Additional details fields
                        'mother_name' => $user->mother_name ?? '',
                        'blood' => $user->blood ?? '',
                        'weight' => $user->weight ?? '',
                        'height' => $user->height ?? '',
                        'ethnic' => $user->ethnic ?? '',
                        
                        // Bank fields
                        'bank_name' => $user->bank_name ?? '',
                        'bank_address' => $user->bank_address ?? '',
                        'bank_account' => $user->bank_account ?? '',
                        'account_name' => $user->account_name ?? '',
                        'bank_code' => $user->bank_code ?? '',
                    ],
                ]);
                
                $apiResult = json_decode($apiResponse->getBody()->getContents(), true);
                \Log::info('Employee data sent to API successfully', ['response' => $apiResult]);
                
            } catch (\Exception $e) {
                \Log::error('Candidate status update or API call failed:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
                // Don't fail the whole assignment if status update or API fails
                return response()->json([
                    'success' => false,
                    'message' => 'Assignment failed: ' . $e->getMessage()
                ]);
            }
            
            $message = $job->project_id 
                ? "Candidate assigned successfully to project: {$job->project->name}. Data sent to external system."
                : "Candidate processed successfully. Data sent to external system.";
            
            return response()->json([
                'success' => true,
                'message' => $message
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error:', $e->errors());
            return response()->json([
                'success' => false,
                'message' => 'Validation failed: ' . implode(', ', $e->errors())
            ]);
        } catch (\Exception $e) {
            \Log::error('HireCandidate error:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'message' => 'Error occurred: ' . $e->getMessage()
            ]);
        }
    }

    public function moveApplication(Request $request)
    {
        try {
            $request->validate([
                'application_id' => 'required|exists:applied_jobs,id',
                'group_id' => 'required|exists:application_groups,id'
            ]);

            $application = AppliedJob::with(['candidate.user', 'job.company', 'applicationGroup'])
                                   ->findOrFail($request->application_id);
            
            // Check if application belongs to company
            if ($application->job->company_id != currentCompanyId()) {
                return response()->json([
                    'success' => false,
                    'message' => __('unauthorized_action')
                ], 403);
            }

            // Get old status before update
            $oldStatus = $application->applicationGroup;
            
            // Update application status
            $application->update([
                'application_group_id' => $request->group_id
            ]);

            // Get new status after update
            $newStatus = \App\Models\ApplicationGroup::findOrFail($request->group_id);

            // Fire event for notification
            event(new ApplicationStatusChanged($application, $newStatus, $oldStatus));

            return response()->json([
                'success' => true,
                'message' => __('status_updated_successfully')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('something_went_wrong')
            ], 500);
        }
    }

    /**
     * Company bookmark candidate
     *
     * @return Response
     */
    public function companyBookmarkCandidate(Request $request, Candidate $candidate)
    {
        try {
        $company = currentCompany();

        if ($request->cat) {
            // DISABLED: Plan CV view limit removed
            // $user_plan = $company->userPlan;

            // if (isset($user_plan) && $user_plan->candidate_cv_view_limit <= 0) {
            //     return response()->json([
            //         'message' => __('you_have_reached_your_limit_for_viewing_candidate_cv_please_upgrade_your_plan'),
            //         'success' => false,
            //         'redirect_url' => route('website.plan'),
            //     ]);
            // }

            // isset($user_plan) ? $user_plan->decrement('candidate_cv_view_limit') : '';
        }

        $check = $company->bookmarkCandidates()->toggle($candidate->id);

        if ($check['attached'] == [$candidate->id]) {
            DB::table('bookmark_company')
                ->where('company_id', currentCompany()->id)
                ->where('candidate_id', $candidate->id)
                ->update(['category_id' => $request->cat]);

            // make notification to candidate
            $user = Auth::user('user');
            if ($candidate->user->shortlisted_alert) {
                Notification::send($candidate->user, new CandidateBookmarkNotification($user, $candidate));
            }
            // notify to company
            Notification::send(auth()->user(), new CandidateBookmarkNotification($user, $candidate));

            flashSuccess(__(fuck));
        } else {
            flashSuccess(__('candidate_removed_from_bookmark_list'));
        }

        return back();
        } catch (\Exception $e) {
            flashError('An error occurred: '.$e->getMessage());

            return back();
        }
    }

    public function companyHireCandidate(Request $request, Candidate $candidate)
    {
        try {
        $company = currentCompany();

        if ($request->cat) {
            // DISABLED: Plan CV view limit removed
            // $user_plan = $company->userPlan;

            // if (isset($user_plan) && $user_plan->candidate_cv_view_limit <= 0) {
            //     return response()->json([
            //         'message' => __('you_have_reached_your_limit_for_viewing_candidate_cv_please_upgrade_your_plan'),
            //         'success' => false,
            //         'redirect_url' => route('website.plan'),
            //     ]);
            // }

            // isset($user_plan) ? $user_plan->decrement('candidate_cv_view_limit') : '';
        }

        $check = $company->bookmarkCandidates()->toggle($candidate->id);

        if ($check['attached'] == [$candidate->id]) {
            DB::table('bookmark_company')
                ->where('company_id', currentCompany()->id)
                ->where('candidate_id', $candidate->id)
                ->update(['category_id' => $request->cat]);

            // make notification to candidate
            $user = Auth::user('user');
            if ($candidate->user->shortlisted_alert) {
                Notification::send($candidate->user, new CandidateBookmarkNotification($user, $candidate));
            }
            // notify to company
            Notification::send(auth()->user(), new CandidateBookmarkNotification($user, $candidate));

            flashSuccess(__('candidate_added_to_bookmark_list'));
        } else {
            flashSuccess(__('candidate_removed_from_bookmark_list'));
        }

        return back();
        } catch (\Exception $e) {
            flashError('An error occurred: '.$e->getMessage());

            return back();
        }
    }

    /**
     * Company setting page
     *
     * @param  Request  $request
     * @param  Candidate  $candidate
     * @return Response
     */
    public function setting()
    {
        try {
            $data['user'] = User::with('company', 'contactInfo', 'socialInfo')->findOrFail(auth('user')->id());
            $data['socials'] = $data['user']->socialInfo;
            $data['contact'] = $data['user']->contactInfo;
            $data['organization_types'] = OrganizationType::all()->sortBy('name');
            $data['industry_types'] = IndustryType::all()->sortBy('name');
            $data['team_sizes'] = TeamSize::all();

            return view('frontend.pages.company.setting', $data);
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Company setting update
     *
     * @return Response
     */

    public function settingUpdateInformation(Request $request)
    {
        try {
            (new CompanySettingUpdateService())->update($request);

            flashSuccess(__('profile_updated'));

            return back();
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Company Plan
     * DISABLED: Plan functionality removed
     *
     * @return \Illuminate\Http\Response
     */
    /*
    // DISABLED: Plan functionality removed
    public function plan()
    {
        // Plan system has been disabled
        flashError('Plan functionality has been disabled.');
        return redirect()->route('company.dashboard');
        
        // try {
        //     $current_language = currentLanguage();
        //     $current_language_code = $current_language ? $current_language->code : config('diangraha.default_language');
        //     $userplan = UserPlan::with([
        //         'plan' => function ($q) use ($current_language_code) {
        //             $q->with([
        //                 'descriptions' => function ($q) use ($current_language_code) {
        //                     $q->where('locale', $current_language_code);
        //                 },
        //             ]);
        //         },
        //     ])
        //         ->companyData()
        //         ->firstOrFail();
        //     // $transactions = Earning::with('plan:id,label', 'manualPayment:id,name')
        //     //     ->companyData()
        //     //     ->latest()
        //     //     ->paginate(6);
        //     $transactions = collect(); // Empty collection since payments removed

        //     return view('frontend.pages.company.plan', compact('userplan', 'transactions', 'current_language', 'current_language_code'));
        // } catch (\Exception $e) {
        //     flashError('An error occurred: ' . $e->getMessage());

        //     return back();
        // }
    }
    */

    // Payment-related methods removed: downloadTransactionInvoice, viewTransactionInvoice

    /**
     * Account Progress
     *
     * @return \Illuminate\Http\Response
     */
    public function accountProgress()
    {
        try {
            $data['user'] = User::with('company', 'contactInfo', 'socialInfo')->findOrFail(auth()->user()->id);
            $data['countries'] = Country::all();
            $data['industry_types'] = IndustryType::all()->sortBy('name');
            $data['organization_types'] = OrganizationType::all()->sortBy('name');
            $data['team_sizes'] = TeamSize::all();
            $title = cms::first()->account_setup_title;
            $subtitle = cms::first()->account_setup_subtitle;
            $data['title'] = $title;
            $data['subtitle'] = $subtitle;
            $data['socials'] = $data['user']->socialInfo;

            if (request()->has('complete')) {
                return view('frontend.pages.company.account-progress.complete', compact('title', 'subtitle'));
            }

            return view('frontend.pages.company.account-progress', $data);
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Profile Complete Progress
     *
     * @return \Illuminate\Http\Response
     */
    public function profileCompleteProgress(Request $request)
    {
        try {
            return (new CompanyAccountProgressService())->execute($request);
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Make Job Expire
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function makeJobExpire(Job $job)
    {
        try {
            $job->update(['status' => 'expired']);

            flashSuccess(__('job_status_now_expire'));

            return back();
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Make Job Active
     *
     * @return \Illuminate\Http\Response
     */
    public function makeJobActive(Job $job)
    {
        try {
            $job->update(['status' => 'active']);

            flashSuccess('Job Status Now Active');

            return back();
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Bookmark Categories
     *
     * @return \Illuminate\Http\Response
     */
    public function bookmarkCategories(Request $request)
    {
        try {
            $query = CompanyBookmarkCategory::where('company_id', currentCompanyId());
            $categories = $query->simplePaginate(12);
            $dataCount = CompanyBookmarkCategory::where('company_id', currentCompanyId())->count();

            if ($request->ajax) {
                return response()->json($query->get());
            }

            return view('frontend.pages.company.bookmark-category', compact('categories', 'dataCount'));
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Bookmark Category Store
     *
     * @return \Illuminate\Http\Response
     */
    public function bookmarkCategoriesStore(Request $request)
    {
        try {
            $request->validate(['name' => 'required| min:2']);

            CompanyBookmarkCategory::create([
                'company_id' => currentCompanyId(),
                'name' => $request->name,
            ]);

            flashSuccess(__('category_created_successfully'));

            return back();
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Bookmark Category Edit
     *
     * @return \Illuminate\Http\Response
     */
    public function bookmarkCategoriesEdit(CompanyBookmarkCategory $category)
    {
        try {
            $categories = CompanyBookmarkCategory::where('company_id', currentCompanyId())->simplePaginate(12);
            $dataCount = CompanyBookmarkCategory::where('company_id', currentCompanyId())->count();

            return view('frontend.pages.company.bookmark-category', compact('categories', 'dataCount', 'category'));
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Bookmark Category Update
     *
     * @return \Illuminate\Http\Response
     */
    public function bookmarkCategoriesUpdate(Request $request, CompanyBookmarkCategory $category)
    {
        try {
            $category->update(['name' => $request->name]);

            flashSuccess(__('category_updated_successfully'));

            return back();
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Bookmark Category Delete
     *
     * @return \Illuminate\Http\Response
     */
    public function bookmarkCategoriesDestroy(CompanyBookmarkCategory $category)
    {
        try {
            $category->delete();

            flashSuccess(__('category_deleted_successfully'));

            return back();
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Job Clone
     *
     * @return \Illuminate\Http\Response
     */
    public function jobClone(Job $job)
    {
        try {
            // DISABLED: Plan limit checking removed
            // $user = authUser();
            // $user_plan = $user->company->userPlan;

            // if (!$user_plan->job_limit) {
            //     session()->flash('error', __('you_have_reached_your_plan_limit_please_upgrade_your_plan'));
            //     return redirect()->route('company.plan');
            // }

            $user = authUser();

            $newJob = $job->replicate();
            $newJob->created_at = now();

            // Plan restrictions disabled - all jobs can be featured/highlighted
            $newJob->featured = $job->featured ? 1 : 0;
            $newJob->highlight = $job->highlight ? 1 : 0;

            // if ($job->featured && $user_plan->featured_job_limit) {
            //     $newJob->featured = 1;
            //     $user_plan->featured_job_limit = $user_plan->featured_job_limit - 1;
            // } else {
            //     $newJob->featured = 0;
            // }

            // if ($job->highlight && $user_plan->highlight_job_limit) {
            //     $newJob->highlight = 1;
            //     $user_plan->highlight_job_limit = $user_plan->highlight_job_limit - 1;
            // } else {
            //     $newJob->highlight = 0;
            // }

            $newJob->save();
            
            // Plan restrictions disabled - no job limit reductions
            // $user_plan->job_limit = $user_plan->job_limit - 1;
            // $user_plan->save();

            // storePlanInformation();

            flashSuccess(__('job_cloned_successfully'));

            return back();
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    /**
     * Company Username Update
     *
     * @return \Illuminate\Http\Response
     */
    public function usernameUpdate(Request $request)
    {
        try {
            $request->session()->put('type', 'account');

            if ($request->type == 'company_username') {
                $request->validate([
                    'username' => 'required|unique:users,username,' . auth()->user()->id,
                ]);

                authUser()->update([
                    'username' => $request->username,
                ]);

                flashSuccess(__('username_updated_successfully'));

                return back();
            }
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    public function manageQuestion()
    {
        try {
            $questions = currentCompany()
                ->questions()
                ->latest()
                ->simplePaginate(8);
            $dataCount = currentCompany()
                ->questions()
                ->count();

            return view('frontend.pages.company.manage-questions', [
                'questions' => $questions,
                'dataCount' => $dataCount,
            ]);
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    public function storeQuestion(Request $request)
    {
        try {
            if ($request->get('isEditing') == 'true' && $request->get('editingId')) {
                $toEdit = CompanyQuestion::query()->findOrFail($request->get('editingId'));

                $toEdit->update([
                    'title' => $request->get('newQuestion'),
                    'required' => $request->has('isRequired'),
                ]);

                flashSuccess(__('question_updated_success'));

                return back();
            }

            if ($request->wantsJson()) {
                $request->validate(['newQuestion' => 'required']);
                $question = currentCompany()
                    ->questions()
                    ->create([
                        'reuse' => $request->get('newQuestionSave'),
                        'title' => $request->get('newQuestion'),
                        'required' => $request->get('isRequired'),
                    ]);

                return response()->json($question->only('id', 'reuse', 'title', 'required'), 201);
            }
            $request->validate(['newQuestion' => 'required']);
            currentCompany()
                ->questions()
                ->create([
                    'reuse' => $request->has('newQuestionSave'),
                    'title' => $request->get('newQuestion'),
                    'required' => $request->has('isRequired'),
                ]);

            flashSuccess(__('question_created_success'));

            return back();
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }

    public function deleteQuestion(CompanyQuestion $question)
    {
        $question->delete();
        flashSuccess(__('question_deleted_success'));

        return back();
    }

    public function featureToggle(Request $request)
    {
        try {
            if ($request->has('enableQuestion')) {
                currentCompany()->update([
                    'question_feature_enable' => true,
                ]);
                flashSuccess(__('question_feature_enable'));
            } else {
                currentCompany()->update([
                    'question_feature_enable' => false,
                ]);
                flashSuccess(__('question_feature_disabled'));
            }

            return back();
        } catch (\Exception $e) {
            flashError('An error occurred: ' . $e->getMessage());

            return back();
        }
    }
}
