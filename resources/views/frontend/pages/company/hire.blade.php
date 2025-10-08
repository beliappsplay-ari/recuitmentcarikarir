@extends('frontend.layouts.app')

@section('title', __('Hire Candidates'))

@section('main')
    <div class="dashboard-wrapper">
        <div class="container">
            <div class="row">
                {{-- Sidebar --}}
                <x-website.company.sidebar />

                <div class="col-lg-9">
                    <div class="dashboard-right">
                        <div class="row d-flex justify-content-between p-2">
                            <div class="col-sm-12 col-md-6">
                                <h3 class="f-size-18 lh-1 mb-2 p-2">
                                    Hired Candidates
                                </h3>
                            </div>
                        </div>
                        {{-- @php
                            dd($candidate->appliedJobs->where('application_group_id', 5)->first());
                        @endphp --}}
                        {{-- <div class="container">

                            @if ($hiredCandidates->isEmpty())
                                <p>No candidates have been hired yet.</p>
                            @else
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Hired Job Titles</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($hiredCandidates as $candidate)
                                            <tr>
                                                <td>{{ $candidate->user->name ?? 'N/A' }}</td>
                                                <td>{{ $candidate->user->email ?? 'N/A' }}</td>
                                                <td>
                                                    <ul>
                                                        @foreach ($candidate->appliedJobModels->where('application_group_id', 5) as $applied)
                                                            <li>{{ $applied->job->title ?? 'Unknown Job' }}</li>
                                                        @endforeach
                                                    </ul>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div> --}}


                        @if ($hiredCandidates->count() > 0)
                            @foreach ($hiredCandidates as $candidate)
                                <div class="card jobcardStyle1 saved-candidate">
                                    <div class="card-body">
                                        <div class="rt-single-icon-box ">
                                            <div class="icon-thumb">
                                                <div class="profile-image position-relative">
                                                    <a href="javascript:void(0)"
                                                        onclick="showCandidateProfileModal('{{ $candidate->user->username }}')">
                                                        <img src="{{ asset($candidate->photo) }}" alt="">
                                                    </a>
                                                    @if ($candidate->status == 'available')
                                                        <span class="available-alert-header">
                                                            <svg class="circle" width="10" height="10"
                                                                viewBox="0 0 14 14" fill="none"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <circle cx="7" cy="7" r="6"
                                                                    fill="#2ecc71" stroke="white" stroke-width="2">
                                                                </circle>
                                                            </svg>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="iconbox-content">
                                                <div class="post-info2">
                                                    <div class="post-main-title">
                                                        <a href="javascript:void(0)"
                                                            onclick="showCandidateProfileModal('{{ $candidate->user->username }}')">
                                                            {{ $candidate->user->name }}
                                                        </a>
                                                    </div>
                                                    <span class="loacton text-gray-400 ">
                                                        @foreach ($candidate->appliedJobModels->where('application_group_id', 5) as $applied)
                                                            hired as {{ $applied->job->title ?? 'Unknown Job' }}
                                                            @if($applied->job->project)
                                                                - Project: {{ $applied->job->project->name }}
                                                            @endif
                                                        @endforeach
                                                    </span>
                                                    <div class="mt-2">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <span class="badge {{ $candidate->form_completed ? 'bg-success' : 'bg-warning' }}">
                                                                    Form: {{ $candidate->form_completed ? 'Completed' : 'Pending' }}
                                                                </span>
                                                                @if($candidate->form_completed_at)
                                                                    @php
                                                                        try {
                                                                            $formattedDate = $candidate->form_completed_at instanceof \Carbon\Carbon 
                                                                                ? $candidate->form_completed_at->format('d M Y H:i')
                                                                                : \Carbon\Carbon::parse($candidate->form_completed_at)->format('d M Y H:i');
                                                                        } catch (\Exception $e) {
                                                                            $formattedDate = 'Date unavailable';
                                                                        }
                                                                    @endphp
                                                                    <small class="text-muted d-block">{{ $formattedDate }}</small>
                                                                @endif
                                                            </div>
                                                            <div class="col-md-6">
                                                                <span class="badge {{ $candidate->documents_uploaded ? 'bg-success' : 'bg-warning' }}">
                                                                    Documents: {{ $candidate->documents_uploaded ? 'Uploaded' : 'Pending' }}
                                                                </span>
                                                                @if($candidate->documents_uploaded && !empty($candidate->uploaded_documents))
                                                                    <div class="mt-1">
                                                                        @foreach(['ktp_file' => 'KTP', 'photo_file' => 'Photo', 'diploma_file' => 'Diploma', 'transcript_file' => 'Transcript'] as $key => $label)
                                                                            @if(isset($candidate->uploaded_documents[$key]))
                                                                                @php
                                                                                    $filename = basename($candidate->uploaded_documents[$key]);
                                                                                @endphp
                                                                                <a href="{{ route('employee.documents.view', $filename) }}" 
                                                                                   target="_blank" class="btn btn-sm btn-outline-primary me-1 mb-1"
                                                                                   title="View {{ $label }}">
                                                                                    <i class="fas fa-eye me-1"></i>{{ $label }}
                                                                                </a>
                                                                            @endif
                                                                        @endforeach
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        @if($candidate->ready_for_assignment)
                                                            <span class="badge bg-primary mt-1">Ready for Assignment</span>
                                                        @endif
                                                    </div>
                                                    
                                                    {{-- Employee Details Section --}}
                                                    @if($candidate->user->employee_form_completed && ($candidate->user->full_name || $candidate->user->nik || $candidate->user->birth_place))
                                                        <div class="employee-details">
                                                            <h6 class="text-primary mb-2">
                                                                <i class="fas fa-user-tie me-1"></i>Employee Details
                                                            </h6>
                                                            <div class="row g-2 text-sm">
                                                                @if($candidate->user->full_name)
                                                                    <div class="col-md-6">
                                                                        <strong>Full Name:</strong> {{ $candidate->user->full_name }}
                                                                    </div>
                                                                @endif
                                                                @if($candidate->user->nik)
                                                                    <div class="col-md-6">
                                                                        <strong>NIK:</strong> {{ $candidate->user->nik }}
                                                                    </div>
                                                                @endif
                                                                @if($candidate->user->birth_place)
                                                                    <div class="col-md-6">
                                                                        <strong>Birth Place:</strong> {{ $candidate->user->birth_place }}
                                                                    </div>
                                                                @endif
                                                                @if($candidate->user->birth_date)
                                                                    <div class="col-md-6">
                                                                        <strong>Birth Date:</strong> {{ $candidate->user->birth_date }}
                                                                    </div>
                                                                @endif
                                                                @if($candidate->user->gender)
                                                                    <div class="col-md-6">
                                                                        <strong>Gender:</strong> {{ ucfirst($candidate->user->gender) }}
                                                                    </div>
                                                                @endif
                                                                @if($candidate->user->marital_status)
                                                                    <div class="col-md-6">
                                                                        <strong>Marital Status:</strong> {{ $candidate->user->marital_status }}
                                                                    </div>
                                                                @endif
                                                                @if($candidate->user->phone_number)
                                                                    <div class="col-md-6">
                                                                        <strong>Phone:</strong> {{ $candidate->user->phone_number }}
                                                                    </div>
                                                                @endif
                                                                @if($candidate->user->email_address)
                                                                    <div class="col-md-6">
                                                                        <strong>Email:</strong> {{ $candidate->user->email_address }}
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            
                                                            {{-- Address Information --}}
                                                            @if($candidate->user->ktp_address || $candidate->user->permanent_address)
                                                                <div class="mt-3">
                                                                    <h6 class="text-secondary mb-2">
                                                                        <i class="fas fa-map-marker-alt me-1"></i>Address Information
                                                                    </h6>
                                                                    <div class="row g-2 text-sm">
                                                                        @if($candidate->user->ktp_address)
                                                                            <div class="col-12">
                                                                                <strong>KTP Address:</strong><br>
                                                                                <span class="text-muted">{{ $candidate->user->ktp_address }}</span>
                                                                            </div>
                                                                        @endif
                                                                        @if($candidate->user->permanent_address)
                                                                            <div class="col-12 mt-2">
                                                                                <strong>Permanent Address:</strong><br>
                                                                                <span class="text-muted">{{ $candidate->user->permanent_address }}</span>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            @endif
                                                            
                                                            {{-- Work Information --}}
                                                            @if($candidate->user->npwp || $candidate->user->bpjs_kesehatan || $candidate->user->bpjs_ketenagakerjaan)
                                                                <div class="mt-3">
                                                                    <h6 class="text-info mb-2">
                                                                        <i class="fas fa-id-card me-1"></i>Work Documents
                                                                    </h6>
                                                                    <div class="row g-2 text-sm">
                                                                        @if($candidate->user->npwp)
                                                                            <div class="col-md-6">
                                                                                <strong>NPWP:</strong> {{ $candidate->user->npwp }}
                                                                            </div>
                                                                        @endif
                                                                        @if($candidate->user->bpjs_kesehatan)
                                                                            <div class="col-md-6">
                                                                                <strong>BPJS Kesehatan:</strong> {{ $candidate->user->bpjs_kesehatan }}
                                                                            </div>
                                                                        @endif
                                                                        @if($candidate->user->bpjs_ketenagakerjaan)
                                                                            <div class="col-md-6">
                                                                                <strong>BPJS Ketenagakerjaan:</strong> {{ $candidate->user->bpjs_ketenagakerjaan }}
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            @endif
                                                            
                                                            {{-- Emergency Contact --}}
                                                            @if($candidate->user->emergency_contact_name || $candidate->user->emergency_contact_phone)
                                                                <div class="mt-3">
                                                                    <h6 class="text-warning mb-2">
                                                                        <i class="fas fa-phone-alt me-1"></i>Emergency Contact
                                                                    </h6>
                                                                    <div class="row g-2 text-sm">
                                                                        @if($candidate->user->emergency_contact_name)
                                                                            <div class="col-md-6">
                                                                                <strong>Name:</strong> {{ $candidate->user->emergency_contact_name }}
                                                                            </div>
                                                                        @endif
                                                                        @if($candidate->user->emergency_contact_phone)
                                                                            <div class="col-md-6">
                                                                                <strong>Phone:</strong> {{ $candidate->user->emergency_contact_phone }}
                                                                            </div>
                                                                        @endif
                                                                        @if($candidate->user->emergency_contact_relationship)
                                                                            <div class="col-md-6">
                                                                                <strong>Relationship:</strong> {{ $candidate->user->emergency_contact_relationship }}
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="iconbox-extra align-self-center">
                                                <div>
                                                    @php
                                                        $appliedJob = $candidate->appliedJobModels->where('application_group_id', 5)->first();
                                                        $jobId = $appliedJob ? $appliedJob->job->id : null;
                                                        $candidateUserId = $candidate->user->id ?? null;
                                                    @endphp
                                                    @if($candidate->ready_for_assignment && $jobId && $candidateUserId)
                                                        <a class="btn btn-primary2-50 assign-candidate-btn" href="javascript:void(0)"
                                                        data-candidate-id="{{ $candidate->id }}"
                                                        data-job-id="{{ $jobId }}"
                                                        data-candidate-name="{{ $candidate->user->name }}"
                                                        data-user-id="{{ $candidateUserId }}">
                                                            <span class="button-content-wrapper">
                                                                <span class="button-icon align-icon-right">
                                                                    <i class="ph-check"></i>
                                                                </span>
                                                                <span class="button-text">
                                                                    Assign
                                                                </span>
                                                            </span>
                                                        </a>
                                                    @elseif(!$candidate->ready_for_assignment)
                                                        <button class="btn btn-secondary" disabled title="Form and documents must be completed first">
                                                            <span class="button-content-wrapper">
                                                                <span class="button-icon align-icon-right">
                                                                    <i class="ph-clock"></i>
                                                                </span>
                                                                <span class="button-text">
                                                                    Waiting
                                                                </span>
                                                            </span>
                                                        </button>
                                                    @else
                                                        <button class="btn btn-warning" disabled title="Missing job or candidate information">
                                                            <span class="button-content-wrapper">
                                                                <span class="button-icon align-icon-right">
                                                                    <i class="ph-warning"></i>
                                                                </span>
                                                                <span class="button-text">
                                                                    Data Missing
                                                                </span>
                                                            </span>
                                                        </button>
                                                    @endif
                                                </div>
                                                
                                                <div class="rt">
                                                    <button type="button" class="btn btn-icon hover:bg-gray-50"
                                                        id="dropdownMenuButton1" data-bs-toggle="dropdown"
                                                        aria-expanded="false">
                                                        <svg width="24" height="24" viewBox="0 0 24 24"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M12 13.125C12.6213 13.125 13.125 12.6213 13.125 12C13.125 11.3787 12.6213 10.875 12 10.875C11.3787 10.875 10.875 11.3787 10.875 12C10.875 12.6213 11.3787 13.125 12 13.125Z"
                                                                fill="#767F8C" stroke="#767F8C"></path>
                                                            <path
                                                                d="M12 6.65039C12.6213 6.65039 13.125 6.14671 13.125 5.52539C13.125 4.90407 12.6213 4.40039 12 4.40039C11.3787 4.40039 10.875 4.90407 10.875 5.52539C10.875 6.14671 11.3787 6.65039 12 6.65039Z"
                                                                fill="#767F8C" stroke="#767F8C"></path>
                                                            <path
                                                                d="M12 19.6094C12.6213 19.6094 13.125 19.1057 13.125 18.4844C13.125 17.8631 12.6213 17.3594 12 17.3594C11.3787 17.3594 10.875 17.8631 10.875 18.4844C10.875 19.1057 11.3787 19.6094 12 19.6094Z"
                                                                fill="#767F8C" stroke="#767F8C"></path>
                                                        </svg>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end company-dashboard-dropdown"
                                                        aria-labelledby="dropdownMenuButton1">
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:void(0)"
                                                                onclick="showCandidateProfileModal('{{ $candidate->user->username }}')">
                                                                <svg width="20" height="20" fill="none"
                                                                    stroke="currentColor" viewBox="0 0 24 24"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                    </path>
                                                                </svg>
                                                                {{ __('view_profile') }}
                                                            </a>                                                                                                                      
                                                        </li>
                                                        <li>
                                                            <a target="__blank" class="dropdown-item"
                                                                href="mailto:{{ $candidate->user->email }}">
                                                                <svg width="20" height="20" fill="none"
                                                                    stroke="currentColor" viewBox="0 0 24 24"
                                                                    xmlns="http://www.w3.org/2000/svg">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76">
                                                                    </path>
                                                                </svg>
                                                                {{ __('send_email') }}
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="card jobcardStyle1 saved-candidate">
                                <div class="card-body">
                                    <div class="text-center">
                                        <x-svg.not-found-icon />
                                        <p class="mt-4">{{ __('no_data_found') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    {{-- @if ($hiredCandidates->total() > $hiredCandidates->count())
                        <nav>
                            {{ $hiredCandidates->links('vendor.pagination.frontend') }}
                        </nav>
                    @endif --}}
                </div>
            </div>
        </div>
        <!-- ============================= -->
        <!-- Modal -->
        <x-website.modal.candidate-profile-modal />
        <!-- ============================= -->
    </div>
@endsection

@section('frontend_links')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        #categoryForm {
            width: 60% !important;
        }
        
        /* Employee Details Styling */
        .employee-details {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
        }
        
        .employee-details h6 {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .employee-details .text-sm {
            font-size: 12px;
            line-height: 1.4;
        }
        
        .employee-details strong {
            color: #495057;
            font-weight: 600;
        }
        
        .employee-details .text-muted {
            color: #6c757d !important;
        }
        
        .saved-candidate .card-body {
            padding: 20px;
        }
        
        .iconbox-content {
            flex: 1;
        }
        
        .badge {
            font-size: 11px;
            padding: 4px 8px;
        }
    </style>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            console.log('=== DOCUMENT READY FIRED ===');
            console.log('jQuery is loaded:', typeof $ !== 'undefined');
            console.log('Swal is loaded:', typeof Swal !== 'undefined');
            
            // Only initialize Select2 if it exists and elements are found
            if (typeof $.fn.select2 !== 'undefined') {
                var projectDropdowns = $('[id^="projectDropdown"]');
                if (projectDropdowns.length > 0) {
                    projectDropdowns.select2({
                        placeholder: "Select Project",
                        allowClear: true,
                        width: '100%'
                    });
                    console.log('Select2 initialized for', projectDropdowns.length, 'dropdowns');
                } else {
                    console.log('No project dropdowns found');
                }
            } else {
                console.log('Select2 not available');
            }
            
            // Assignment button click event handler
            $(document).on('click', '.assign-candidate-btn', function(e) {
                e.preventDefault();
                console.log('=== ASSIGN BUTTON CLICKED ===');
                
                var candidateId = $(this).data('candidate-id');
                var jobId = $(this).data('job-id');
                var candidateName = $(this).data('candidate-name');
                var userId = $(this).data('user-id');
                
                console.log('Candidate ID:', candidateId);
                console.log('Job ID:', jobId);
                console.log('Candidate Name:', candidateName);
                console.log('User ID:', userId);
                
                // Test Swal immediately
                console.log('Testing Swal...');
                Swal.fire({
                    title: 'Button Clicked!',
                    text: 'Assignment button was clicked successfully',
                    icon: 'info',
                    timer: 2000
                }).then(() => {
                    console.log('Test Swal completed, proceeding with confirmation...');
                    confirmAssignment(candidateId, jobId, candidateName, userId);
                });
            });
            
            // Confirm assignment function
            function confirmAssignment(candidateId, jobId, candidateName, userId) {
                console.log('=== CONFIRM ASSIGNMENT FUNCTION ===');
                
                // Validate required data
                if (!candidateId || !jobId) {
                    console.log('ERROR: Missing required data');
                    console.log('candidateId:', candidateId, 'jobId:', jobId);
                    Swal.fire({
                        title: 'Error!',
                        text: 'Missing candidate or job information. Cannot proceed with assignment.',
                        icon: 'error',
                        timer: 3000
                    });
                    return;
                }

                // Show confirmation dialog
                Swal.fire({
                    title: 'Assign Candidate',
                    html: 'Are you sure you want to assign <strong>' + candidateName + '</strong> to this project?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, assign now!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    console.log('Confirmation result:', result);
                    console.log('result.isConfirmed:', result.isConfirmed);
                    console.log('result.value:', result.value);
                    
                    // Handle both SweetAlert v1 and v2 formats
                    const isConfirmed = result.isConfirmed || result.value === true;
                    
                    if (isConfirmed) {
                        console.log('User confirmed, calling assignCandidate...');
                        assignCandidate(candidateId, jobId);
                    } else {
                        console.log('User cancelled assignment');
                    }
                });
            }
            
            // Assignment function
            function assignCandidate(candidateId, jobId) {
                console.log('=== ASSIGNMENT FUNCTION CALLED ===');
                console.log('Candidate ID:', candidateId);
                console.log('Job ID:', jobId);
                console.log('Route URL:', "{{ route('company.hire.candidate') }}");
                console.log('CSRF Token:', "{{ csrf_token() }}");
                
                var requestData = {
                    candidate_id: candidateId,
                    job_id: jobId,
                    _token: "{{ csrf_token() }}"
                };
                
                console.log('Request data:', requestData);
                
                // Show loading state
                Swal.fire({
                    title: 'Processing...',
                    text: 'Assigning candidate to project...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        console.log('Loading modal opened');
                        Swal.showLoading();
                    }
                });
                
                // AJAX call to assign candidate
                console.log('Starting AJAX request...');
                
                $.ajax({
                    url: "{{ route('company.hire.candidate') }}",
                    type: "POST",
                    data: requestData,
                    dataType: 'json',
                    timeout: 30000,
                    beforeSend: function() {
                        console.log('AJAX beforeSend called');
                    },
                    success: function(response) {
                        console.log('=== AJAX SUCCESS ===');
                        console.log('Response:', response);
                        
                        if (response.success) {
                            console.log('Assignment successful');
                            Swal.fire({
                                title: 'Success!',
                                text: response.message || 'Candidate has been successfully assigned to the project!',
                                icon: 'success',
                                timer: 5000,
                                showConfirmButton: true,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                console.log('Reloading page...');
                                location.reload();
                            });
                        } else {
                            console.log('Assignment failed:', response.message);
                            Swal.fire({
                                title: 'Assignment Failed',
                                text: response.message || 'Something went wrong. Please try again.',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('=== AJAX ERROR ===');
                        console.log('Status:', xhr.status);
                        console.log('Response:', xhr.responseText);
                        console.log('Error:', error);
                        
                        let errorMessage = 'Something went wrong. Please try again.';
                        
                        if (xhr.status === 422) {
                            try {
                                const errorResponse = JSON.parse(xhr.responseText);
                                if (errorResponse.errors) {
                                    const firstError = Object.values(errorResponse.errors)[0];
                                    errorMessage = Array.isArray(firstError) ? firstError[0] : firstError;
                                } else if (errorResponse.message) {
                                    errorMessage = errorResponse.message;
                                }
                            } catch (e) {
                                console.log('Error parsing response:', e);
                            }
                        } else if (xhr.status === 500) {
                            errorMessage = 'Server error occurred. Please contact support.';
                        } else if (xhr.status === 0) {
                            errorMessage = 'Network error. Please check your connection.';
                        }
                        
                        Swal.fire({
                            title: 'Assignment Failed',
                            text: errorMessage,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
            
            // CategoryForm function
            $('#categoryForm').on('change', function() {
                $(this).submit();
            });
        });

        // Candidate profile modal function - outside document ready for onclick access
        function showCandidateProfileModal(username) {
            console.log('Opening profile modal for:', username);
            
            // AJAX request to get candidate profile data
            $.ajax({
                url: "{{ route('website.candidate.details', '') }}/" + username,
                type: "GET",
                beforeSend: function() {
                    // Show loading
                    $('#candidateProfile').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');
                },
                success: function(data) {
                    console.log('Profile data loaded');
                    $('#candidateProfile').html(data);
                    $('#cvModal').modal('show');
                },
                error: function(xhr, status, error) {
                    console.error('Error loading profile:', error);
                    $('#candidateProfile').html('<div class="alert alert-danger">Error loading profile data</div>');
                }
            });
        }

        function capitalizeFirstLetter(string) {
            return string[0].toUpperCase() + string.slice(1);
        }
    </script>
@endsection
