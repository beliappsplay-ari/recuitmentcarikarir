<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Http\Traits\CandidateAble;
use App\Http\Traits\CandidateSkillAble;
use App\Http\Traits\HasCandidateResume;
use App\Models\AppliedJob;
use App\Models\Candidate;
use App\Models\CandidateLanguage;
use App\Models\CandidateResume;
use App\Models\Company;
use App\Models\ContactInfo;
use App\Models\Education;
use App\Models\Experience;
use App\Models\JobRole;
use App\Models\Profession;
use App\Models\Project;
use App\Models\Skill;
use App\Services\Website\Candidate\CandidateSettingUpdateService;
use App\Services\Website\Candidate\DashboardService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use App\Models\User;

class CandidateController extends Controller
{
    use CandidateAble, CandidateSkillAble, HasCandidateResume;



    public function __construct()
    {
        $this->middleware('access_limitation')->only([
            'settingUpdate',
        ]);
    }

    /**
     * Candidate dashboard
     *
     * @return \Illuminate\Http\Response
     */
    public function dashboard()
    {
        try {
            $data = (new DashboardService())->execute();
            $userCandidateId = Auth::user()->candidate->id;
            $userEmpno = Auth::user()->empno;
            $hasGroup5 = AppliedJob::where('candidate_id', $userCandidateId) // or another foreign key
            ->where('application_group_id', 5)
            ->exists();

            $data['empno'] = $userEmpno;

            $data['hasGroup5'] = $hasGroup5;

            if ($hasGroup5) {
                $jobTitles = AppliedJob::where('candidate_id', $userCandidateId)
                    ->where('application_group_id', 5)
                    ->join('jobs', 'applied_jobs.job_id', '=', 'jobs.id')
                    ->pluck('jobs.title'); // ambil hanya kolom title

                $data['group5JobTitles'] = $jobTitles;
            }

            return view('frontend.pages.candidate.dashboard', $data);
        } catch (\Exception $e) {
            flashError('An error occurred: '.$e->getMessage());

            return back();
        }
    }

    /**
     * Candidate notification page
     *
     * @return \Illuminate\Http\Response
     */
    public function allNotification()
    {
        try {
            $notifications = auth()
                ->user()
                ->notifications()
                ->paginate(12);

            return view('frontend.pages.candidate.all-notification', compact('notifications'));
        } catch (\Exception $e) {
            flashError('An error occurred: '.$e->getMessage());

            return back();
        }
    }

    /**
     * Candidate job alert page
     *
     * @return \Illuminate\Http\Response
     */
    public function jobAlerts()
    {
        try {
            $notifications = auth()
                ->user()
                ->notifications()
                ->where('type', 'App\Notifications\Website\Candidate\RelatedJobNotification')
                ->paginate(12);

            return view('frontend.pages.candidate.job-alerts', compact('notifications'));
        } catch (\Exception $e) {
            flashError('An error occurred: '.$e->getMessage());

            return back();
        }
    }

    /**
     * Candidate applied job page
     *
     * @return \Illuminate\Http\Response
     */
    public function appliedjobs(Request $request)
    {
        try {
            $candidate = Candidate::where('user_id', auth()->id())->first();
            if (empty($candidate)) {
                $candidate = new Candidate();
                $candidate->user_id = auth()->id();
                $candidate->save();
            }

            $resumes = CandidateResume::where('candidate_id', $candidate->id)->get();
            $applied_jobs = AppliedJob::with('applicationGroup:id,name')
                ->where('candidate_id', $candidate->id)
                ->get();

            $appliedJobs = $candidate
                ->appliedJobs()
                ->paginate(8)
                ->through(function ($application) use ($applied_jobs, $resumes) {
                    $application_group = $applied_jobs->where('job_id', $application->id)->first();
                    $resume = $resumes->where('id', $application_group->candidate_resume_id)->first();
                    $application->application_status = $application_group->applicationGroup->name;
                    $application->cover_letter = $application_group->cover_letter;
                    $application->cv_file = $resume ? $resume->file : '';
                    $application->cv_name = $resume ? $resume->name : '';

                    return $application;
                });

            return view('frontend.pages.candidate.applied-jobs', compact('appliedJobs'));
        } catch (\Exception $e) {
            flashError('An error occurred: '.$e->getMessage());

            return back();
        }
    }

    public function employeedetails(Request $request)
    {
        $user = Auth::user();

        $empno = $user->empno;
        if (!empty($empno)) {
            $client = new Client();
            $response = $client->request('POST', env('API_URL').'employee/get', [
                'headers' => ['X-Client' => '7324bsfdsdf*&Uhdj*435JgJHJJjhhdf&^!@'],
                'form_params' => [
                    'empno' => $empno
                ]
            ]);
            $statusCode = $response->getStatusCode();
            $body = $response->getBody()->getContents();

            $data = json_decode($body, true);
            
            // Add uploaded documents info
            $uploadedDocuments = $user->uploaded_documents ? json_decode($user->uploaded_documents, true) : [];
            
            return view('frontend.pages.candidate.employeedetails',compact('user'), [
                'data' => $data,
                'uploadedDocuments' => $uploadedDocuments,
                'formCompleted' => $user->employee_form_completed ?? false,
                'documentsUploaded' => $user->documents_uploaded ?? false
            ]);

        } else {
            $user = Auth::user();
            
            // Get project name from user's project_id
            $projectName = 'CMI-DGE'; // default value
            if ($user->project_id) {
                $project = \App\Models\Project::find($user->project_id);
                if ($project) {
                    $projectName = $project->name;
                }
            }
            
            $client = new Client();
            $response = $client->request('POST', env('API_URL').'employee/generateEmpno', [
                'headers' => ['X-Client' => '7324bsfdsdf*&Uhdj*435JgJHJJjhhdf&^!@'],
                'form_params' => ['project' => $projectName]
            ]);
            $body = $response->getBody()->getContents();

            $data = json_decode($body, true);
            
            // Add uploaded documents info for new employee form
            $uploadedDocuments = $user->uploaded_documents ? json_decode($user->uploaded_documents, true) : [];
            
            return view('frontend.pages.candidate.newemployeedetails',compact('user'), [
                'data' => $data,
                'uploadedDocuments' => $uploadedDocuments,
                'formCompleted' => $user->employee_form_completed ?? false,
                'documentsUploaded' => $user->documents_uploaded ?? false
            ]);
        }
    }

    public function employeedetailscreate(Request $request)
    {
        $user = Auth::user();
        
        // Get existing uploaded documents
        $existingDocuments = $user->uploaded_documents ? json_decode($user->uploaded_documents, true) : [];
        
        // Build validation rules based on existing documents
        $validationRules = [
            'empno' => 'required|string|unique:users,empno,' . $user->id,
        ];
        
        // Only require files that haven't been uploaded yet
        $fileTypes = ['ktp_file', 'photo_file', 'diploma_file', 'transcript_file'];
        foreach ($fileTypes as $fileType) {
            if (!isset($existingDocuments[$fileType])) {
                // File is required if not already uploaded
                if ($fileType == 'photo_file') {
                    $validationRules[$fileType] = 'required|file|mimes:jpg,jpeg,png|max:2048';
                } else {
                    $validationRules[$fileType] = 'required|file|mimes:jpg,jpeg,png,pdf|max:2048';
                }
            } else {
                // File is optional if already exists
                if ($fileType == 'photo_file') {
                    $validationRules[$fileType] = 'nullable|file|mimes:jpg,jpeg,png|max:2048';
                } else {
                    $validationRules[$fileType] = 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048';
                }
            }
        }
        
        $request->validate($validationRules);
        
        // Handle file uploads
        $uploadedFiles = $existingDocuments; // Start with existing files
        
        foreach ($fileTypes as $fileType) {
            if ($request->hasFile($fileType)) {
                $file = $request->file($fileType);
                $fileName = $user->id . '_' . $fileType . '_' . time() . '.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs('employee_documents', $fileName, 'public');
                $uploadedFiles[$fileType] = $filePath;
            }
        }

        // Update user with form completion and documents
        $user = User::updateOrCreate(['email' => $user->email], [
            'empno' => $request->empno,
            'name' => $user->name,
            'email' => $user->email,
            'ktp' => $request->ktp,
            'npwp_no' => $request->NPWPNo,
            'jamsostek_no' => $request->JamsostekNo,
            'date_of_birth' => $request->dateOfBirth,
            'place_of_birth' => $request->PlaceOfBirth,
            'sex' => $request->Sex,
            'marital_status' => $request->MaritalStatus,
            'religion' => $request->Religion,
            'nationality' => $request->Nationality,
            'permanent_address' => $request->PermanentAddress,
            'permanent_city' => $request->PermanentCity,
            'correspondence_address' => $request->CorrespondenceAddress,
            'correspondence_city' => $request->CorrespondenceCity,
            'telephone_no' => $request->TelephoneNo,
            'employee_form_completed' => true,
            'employee_form_completed_at' => now(),
            'documents_uploaded' => true,
            'uploaded_documents' => json_encode($uploadedFiles),
            'ready_for_assignment' => true,
        ]);
        
        // Send to external API
        $client = new Client();
        $response = $client->request('POST', env('API_URL').'employee/create', [
            'headers' => ['X-Client' => '7324bsfdsdf*&Uhdj*435JgJHJJjhhdf&^!@'],
            'form_params' => [
                'empno' => $request->empno,
                'fullname' => $user->name,
                'email' => $user->email,
                'ktp' => $request->ktp,
                'NPWPNo' => $request->NPWPNo,
                'JamsostekNo' => $request->JamsostekNo,
                'dateOfBirth' => $request->dateOfBirth,
                'PlaceOfBirth' => $request->PlaceOfBirth,
                'Sex' => $request->Sex,
                'MaritalStatus' => $request->MaritalStatus,
                'Religion' => $request->Religion,
                'Nationality' => $request->Nationality,
                'PermanentAddress' => $request->PermanentAddress,
                'PermanentCity' => $request->PermanentCity,
                'CorrespondenceAddress' => $request->CorrespondenceAddress,
                'CorrespondenceCity' => $request->CorrespondenceCity,
                'TelephoneNo' => $request->TelephoneNo
            ],
        ]);

        return redirect()->route('candidate.employeedetails')->with('success', 'Employee form and documents submitted successfully! Please wait for company review.');
    }
    public function employeedetailsupdate(Request $request)
    {
        $user = Auth::user();
        
        // Get existing uploaded documents
        $existingDocuments = $user->uploaded_documents ? json_decode($user->uploaded_documents, true) : [];
        
        // Build validation rules
        $validationRules = [
            'empno' => 'required|string',
        ];
        
        // Handle file uploads
        $fileTypes = ['ktp_file', 'photo_file', 'diploma_file', 'transcript_file'];
        foreach ($fileTypes as $fileType) {
            if ($fileType == 'photo_file') {
                $validationRules[$fileType] = 'nullable|file|mimes:jpg,jpeg,png|max:2048';
            } else {
                $validationRules[$fileType] = 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048';
            }
        }
        
        $request->validate($validationRules);
        
        // Handle file uploads
        $uploadedFiles = $existingDocuments; // Start with existing files
        
        foreach ($fileTypes as $fileType) {
            if ($request->hasFile($fileType)) {
                $file = $request->file($fileType);
                $fileName = $user->id . '_' . $fileType . '_' . time() . '.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs('employee_documents', $fileName, 'public');
                $uploadedFiles[$fileType] = $filePath;
            }
        }

        // Update user with new data and documents
        $user->update([
            'ktp' => $request->ktp,
            'npwp_no' => $request->NPWPNo,
            'jamsostek_no' => $request->JamsostekNo,
            'date_of_birth' => $request->dateOfBirth,
            'place_of_birth' => $request->PlaceOfBirth,
            'sex' => $request->Sex,
            'marital_status' => $request->MaritalStatus,
            'religion' => $request->Religion,
            'nationality' => $request->Nationality,
            'permanent_address' => $request->PermanentAddress,
            'permanent_city' => $request->PermanentCity,
            'correspondence_address' => $request->CorrespondenceAddress,
            'correspondence_city' => $request->CorrespondenceCity,
            'telephone_no' => $request->TelephoneNo,
            'uploaded_documents' => json_encode($uploadedFiles),
        ]);

        // Send to external API
        $client = new Client();
        $response = $client->request('POST', env('API_URL').'employee/update', [
            'headers' => ['X-Client' => '7324bsfdsdf*&Uhdj*435JgJHJJjhhdf&^!@'],
            'form_params' => [
                'empno' => $user->empno,
                'fullname' => $user->name,
                'email' => $user->email,
                'ktp' => $request->ktp,
                'NPWPNo' => $request->NPWPNo,
                'JamsostekNo' => $request->JamsostekNo,
                'dateOfBirth' => $request->dateOfBirth,
                'PlaceOfBirth' => $request->PlaceOfBirth,
                'Sex' => $request->Sex,
                'MaritalStatus' => $request->MaritalStatus,
                'Religion' => $request->Religion,
                'Nationality' => $request->Nationality,
                'PermanentAddress' => $request->PermanentAddress,
                'PermanentCity' => $request->PermanentCity,
                'CorrespondenceAddress' => $request->CorrespondenceAddress,
                'CorrespondenceCity' => $request->CorrespondenceCity,
                'TelephoneNo' => $request->TelephoneNo
            ],
        ]);

        return redirect()->route('candidate.employeedetails')->with('success', 'Employee details updated successfully!');
    }

    /**
     * Candidate bookmark page
     *
     * @return \Illuminate\Http\Response
     */
    public function bookmarks(Request $request)
    {
        try {
            $candidate = Candidate::where('user_id', auth()->id())->first();
            if (empty($candidate)) {
                $candidate = new Candidate();
                $candidate->user_id = auth()->id();
                $candidate->save();
            }

            $jobs = $candidate
                ->bookmarkJobs()
                ->withCount([
                    'appliedJobs as applied' => function ($q) use ($candidate) {
                        $q->where('candidate_id', $candidate->id);
                    },
                ])
                ->paginate(12);

            if (auth('user')->check() && authUser()->role == 'candidate') {
                $resumes = currentCandidate()->resumes;
            } else {
                $resumes = [];
            }

            return view('frontend.pages.candidate.bookmark', compact('jobs', 'resumes'));
        } catch (\Exception $e) {
            flashError('An error occurred: '.$e->getMessage());

            return back();
        }
    }

    /**
     * Candidate bookmark company toggle
     *
     * @return \Illuminate\Http\Response
     */
    public function bookmarkCompany(Company $company)
    {
        try {
            $company->bookmarkCandidateCompany()->toggle(currentCandidate());

            return back();
        } catch (\Exception $e) {
            flashError('An error occurred: '.$e->getMessage());

            return back();
        }
    }

    /**
     * Candidate settings page
     *
     * @return \Illuminate\Http\Response
     */
    public function setting()
    {
        try {
            $candidate = auth()->user()->candidate;

            if (empty($candidate)) {
                Candidate::create(['user_id' => auth()->id()]);
            }

            // for contact
            $contactInfo = ContactInfo::where('user_id', auth()->id())->first();
            $contact = [];
            if ($contactInfo) {
                $contact = $contactInfo;
            } else {
                $contact = '';
            }

            // for social link
            $socials = auth()->user()->socialInfo;

            // for candidate resume/cv
            $resumes = $candidate->resumes;

            $job_roles = JobRole::all()->sortBy('name');
            $experiences = Experience::all();
            $educations = Education::all();
            $professions = Profession::all()->sortBy('name');
            $skills = Skill::all()->sortBy('name');
            $languages = CandidateLanguage::all(['id', 'name']);
            $candidate->load('skills', 'languages', 'experiences', 'educations', 'jobRoleAlerts:id,candidate_id,job_role_id');

            // Load location data for dropdown
            $countries = \App\Models\SearchCountry::all();
            $states = \App\Models\State::all();
            $cities = \App\Models\City::all();

            return view('frontend.pages.candidate.setting', [
                'candidate' => $candidate->load('skills', 'languages'),
                'contact' => $contact,
                'socials' => $socials,
                'job_roles' => $job_roles,
                'experiences' => $experiences,
                'educations' => $educations,
                'professions' => $professions,
                'resumes' => $resumes,
                'skills' => $skills,
                'candidate_languages' => $languages,
                'countries' => $countries,
                'states' => $states,
                'cities' => $cities,
            ]);
        } catch (\Exception $e) {
            flashError('An error occurred: '.$e->getMessage());

            return back();
        }
    }

    /**
     * Candidate setting update
     *
     * @return \Illuminate\Http\Response
     */
    public function settingUpdate(Request $request)
    {
        try {
            (new CandidateSettingUpdateService())->update($request);

            return back();
        } catch (\Exception $e) {
            flashError('An error occurred: '.$e->getMessage());

            return back();
        }
    }

    /**
     * Candidate username update
     *
     * @return \Illuminate\Http\Response
     */
    public function usernameUpdate(Request $request)
    {
        try {
            $request->session()->put('type', 'account');

            if ($request->type == 'candidate_username') {
                $request->validate([
                    'username' => 'required|unique:users,username,'.auth()->user()->id,
                ]);

                authUser()->update([
                    'username' => $request->username,
                ]);

                flashSuccess(__('username_updated_successfully'));

                return back();
            }
        } catch (\Exception $e) {
            flashError('An error occurred: '.$e->getMessage());

            return back();
        }
    }
}
