@extends('frontend.layouts.app')

@section('title')
    {{ __('Candidates') }}
@endsection

@section('main')
    <div class="dashboard-wrapper">
        <div class="container">
            <div class="row">
                <x-website.company.sidebar />
                <div class="col-lg-9">
                    <div class="dashboard-right">
                        <div class="dashboard-right-header rt-mb-32 mt-5">
                            <div class="left-text m-0">
                                <h3 class="f-size-18 lh-1 m-0">
                                    {{ __('applications') }}                                    
                                </h3>
                            </div>
                        </div>
                        <div class="db-job-card-table">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th style="width: 40%;">{{ __('Candidate') }}</th>
                                        <th style="width: 25%;">{{ __('Job') }}</th>
                                        <th style="width: 20%;">{{ __('Status') }}</th>
                                        <th style="width: 15%;" class="text-center">{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($application_groups as $group)
                                        @foreach($group->applications as $application)
                                            <tr>
                                                <td class="job-info-cell">
                                                    <div class="d-flex align-items-center">
                                                        <div class="candidate-avatar me-3">
                                                            @if($application->candidate->photo)
                                                                <img src="{{ $application->candidate->photo }}" 
                                                                     alt="{{ $application->candidate->user->name }}"
                                                                     class="rounded-circle"
                                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                                            @else
                                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center"
                                                                     style="width: 50px; height: 50px;">
                                                                    <span class="text-white fw-bold">
                                                                        {{ substr($application->candidate->user->name, 0, 1) }}
                                                                    </span>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div>
                                                            <h6 class="mb-1 fw-bold text-gray-900">{{ $application->candidate->user->name }}</h6>
                                                            <p class="text-gray-600 mb-1 small">
                                                                {{ $application->candidate->profession->name ?? 'No profession specified' }}
                                                            </p>
                                                            @if($application->candidate->experience)
                                                                <small class="text-success-500">
                                                                    <i class="fas fa-briefcase me-1"></i>
                                                                    {{ $application->candidate->experience->name }}
                                                                </small>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="text-wrap">
                                                        <h6 class="mb-1 text-gray-900 ft-wt-5">{{ $application->job->title }}</h6>
                                                        <small class="text-gray-600">
                                                            Applied: {{ $application->created_at->format('M d, Y') }}
                                                        </small>
                                                    </div>
                                                </td>
                                                <td>
                                                    <select class="status-select-dropdown" 
                                                            onchange="updateStatus({{ $application->id }}, this.value)">
                                                        @foreach($application_groups as $status_group)
                                                            <option value="{{ $status_group->id }}" 
                                                                {{ $application->application_group_id == $status_group->id ? 'selected' : '' }}>
                                                                {{ $status_group->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td class="text-center">
                                                    <div class="action-buttons d-flex justify-content-center gap-2">
                                                        <button type="button" 
                                                                class="btn btn-outline-primary btn-sm action-btn"
                                                                onclick="showCandidateProfileModal('{{ $application->candidate->user->username }}')"
                                                                title="View Profile">
                                                            <i class="ph-user f-size-16"></i>
                                                        </button>                                                    
                                                        <button type="button"
                                                                class="btn btn-outline-success btn-sm action-btn"
                                                                onclick="downloadCv({{ $application->candidate_resume_id }})"
                                                                title="Download CV">
                                                            <i class="ph-download f-size-16"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-5">
                                                <div class="no-data-section">
                                                    <x-svg.not-found-icon />
                                                    <h5 class="mt-3">{{ __('no_applications_found') }}</h5>
                                                    <p class="text-muted">{{ __('no_candidates_have_applied_for_this_job_yet') }}</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-website.modal.candidate-profile-modal />
@endsection

@section('style')
<style>
    /* Match myjobs table styling */
    .db-job-card-table {
        background: white;
        border-radius: 12px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }
    
    .db-job-card-table table {
        background: white;
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
        margin: 0;
    }
    
    .db-job-card-table thead th {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 20px 24px;
        font-weight: 600;
        color: #334155;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .db-job-card-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s ease;
    }
    
    .db-job-card-table tbody tr:hover {
        background-color: #f8fafc;
    }
    
    .db-job-card-table tbody tr:last-child {
        border-bottom: none;
    }
    
    .db-job-card-table tbody td {
        padding: 20px 24px;
        vertical-align: middle;
        border-bottom: none;
    }
    
    /* Candidate info styling */
    .candidate-avatar img,
    .candidate-avatar div {
        border: 2px solid #e2e8f0;
        transition: all 0.2s ease;
    }
    
    .candidate-avatar:hover img,
    .candidate-avatar:hover div {
        border-color: #0066cc;
        transform: scale(1.05);
    }
    
    .job-info-cell {
        max-width: 350px;
    }
    
    .text-wrap {
        white-space: normal;
        word-wrap: break-word;
        line-height: 1.5;
    }
    
    /* Custom dropdown styling - remove arrows */
    .status-select-dropdown {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background: white;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        padding: 8px 16px;
        font-size: 14px;
        color: #374151;
        cursor: pointer;
        transition: all 0.2s ease;
        width: 100%;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 8px center;
        background-repeat: no-repeat;
        background-size: 16px;
        padding-right: 40px;
    }
    
    .status-select-dropdown:focus {
        outline: none;
        border-color: #0066cc;
        box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.1);
    }
    
    .status-select-dropdown:hover {
        border-color: #9ca3af;
    }
    
    /* Action buttons styling */
    .action-buttons {
        gap: 8px !important;
    }
    
    .action-btn {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        border-width: 1.5px;
    }
    
    .action-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    
    .btn-outline-primary.action-btn {
        border-color: #0066cc;
        color: #0066cc;
        background: white;
    }
    
    .btn-outline-primary.action-btn:hover {
        background: #0066cc;
        color: white;
    }
    
    .btn-outline-success.action-btn {
        border-color: #10b981;
        color: #10b981;
        background: white;
    }
    
    .btn-outline-success.action-btn:hover {
        background: #10b981;
        color: white;
    }
    
    /* Icon styling */
    .action-btn i {
        font-size: 16px;
        line-height: 1;
    }
    
    /* No data section */
    .no-data-section {
        padding: 60px 20px;
        color: #6b7280;
        text-align: center;
    }
    
    .no-data-section h5 {
        color: #374151;
        font-weight: 600;
    }
    
    /* Color utilities to match myjobs */
    .text-gray-900 {
        color: #111827 !important;
    }
    
    .text-gray-600 {
        color: #6b7280 !important;
    }
    
    .text-success-500 {
        color: #10b981 !important;
    }
    
    .ft-wt-5 {
        font-weight: 500;
    }
    
    /* Dashboard header consistency */
    .dashboard-right-header {
        background: white;
        border-radius: 12px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.06);
        padding: 24px;
        margin-bottom: 24px;
    }
    
    /* Responsive design */
    @media (max-width: 768px) {
        .db-job-card-table thead th,
        .db-job-card-table tbody td {
            padding: 12px 16px;
        }
        
        .candidate-avatar {
            margin-bottom: 8px;
        }
        
        .action-buttons {
            flex-direction: column;
            gap: 4px !important;
        }
        
        .job-info-cell {
            max-width: 100%;
        }
        
        .status-select-dropdown {
            font-size: 13px;
            padding: 6px 32px 6px 12px;
        }
    }
</style>
@endsection

@section('script')
<script>
function updateStatus(applicationId, groupId) {
    $.ajax({
        url: "{{ route('company.applications.move') }}",
        type: "POST",
        data: {
            application_id: applicationId,
            group_id: groupId,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.success) {
                toastr.success('{{ __("status_updated_successfully") }}');
            } else {
                toastr.error(response.message);
            }
        },
        error: function(xhr) {
            toastr.error('{{ __("something_went_wrong") }}');
        }
    });
}

function downloadCv(resumeId) {
    axios({
        method: 'get',
        url: `/candidates/download/cv/${resumeId}`,
        responseType: 'blob'
    })
    .then(function(response) {
        const fileURL = window.URL.createObjectURL(new Blob([response.data]));
        const fileLink = document.createElement('a');
        fileLink.href = fileURL;
        fileLink.setAttribute('download', response.headers.filename);
        document.body.appendChild(fileLink);
        fileLink.click();
        document.body.removeChild(fileLink);
    })
    .catch(function(error) {
        toastr.error('{{ __("error_downloading_cv") }}');
    });
}

function showCandidateProfileModal(username) {
    $.ajax({
        url: "{{ route('website.candidate.app.profile.details') }}",
        type: "GET",
        data: { username: username },
        success: function(response) {
            if (!response.success) {
                if (response.redirect_url) {
                    return Swal.fire({
                        title: 'Oops...',
                        text: response.message,
                        icon: 'error',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: "{{ __('upgrade_plan') }}"
                    }).then((result) => {
                        if (result.value) {
                            window.location.href = response.redirect_url;
                        }
                    });
                }
                return Swal.fire('Error', response.message, 'error');
            }

            let data = response.data;
            let social = data.social_info;
            let candidate = data.candidate;
            
            // Set candidate ID for bookmarking and messaging
            $('#candidate_id').val(candidate.id);
            $('#message_candidate_id').val(candidate.id);
            
            // Handle bookmark button visibility
            if (candidate.bookmarked) {
                $('#removeBookmakCandidate').removeClass('d-none');
                $('#bookmakCandidate').addClass('d-none');
            } else {
                $('#bookmakCandidate').removeClass('d-none');
                $('#removeBookmakCandidate').addClass('d-none');
            }

            // Update basic candidate info
            $('.candidate-profile-info h2').html(data.name || 'N/A');
            $('#candidate_image').attr("src", candidate.photo || '{{ asset("frontend/assets/images/all-img/candidate-profile.png") }}');
            $('.candidate-profile-info h4').html(candidate.profession ? capitalizeFirstLetter(candidate.profession.name) : 'No profession specified');
            $('#candidate-bio').html(candidate.bio || 'No biography available');
            
            // Show availability status
            if (candidate.status == 'available') {
                $('.candidate-profile-info h6').removeClass('d-none');
            } else {
                $('.candidate-profile-info h6').addClass('d-none');
            }

            // Update message modal candidate info
            $('#message_candidate_name').text(data.name);
            $('#message_candidate_position').text(candidate.profession?.name || '');
            $('#message_candidate_image').attr('src', candidate.photo || '');

            // Handle social media links
            if (social) {
                $('#facebook').attr('href', social.facebook || '#');
                $('#twitter').attr('href', social.twitter || '#');
                $('#linkedin').attr('href', social.linkedin || '#');
                $('#youtube').attr('href', social.youtube || '#');
                $('#instagram').attr('href', social.instagram || '#');
                $('#github').attr('href', social.github || '#');
                
                // Show/hide social section based on availability
                if (social.facebook || social.twitter || social.linkedin || social.youtube || social.instagram) {
                    $('.social-links').show();
                } else {
                    $('.social-links').hide();
                }
            }

            // Update skills
            if (candidate.skills && candidate.skills.length > 0) {
                $('#candidate_skills span').remove();
                $.each(candidate.skills, function(key, skill) {
                    $('#candidate_skills').append(
                        `<span class="tw-bg-[#E7F0FA] tw-rounded-[4px] tw-text-sm tw-text-[#0A65CC] tw-px-3 tw-py-1.5 tw-m-1">
                            ${skill.name}
                        </span>`
                    );
                });
            }

            // Update languages
            if (candidate.languages && candidate.languages.length > 0) {
                $('#candidate_languages div').remove();
                $.each(candidate.languages, function(key, language) {
                    $('#candidate_languages').append(
                        `<div class="tw-inline-block tw-p-3 tw-bg-[#F1F2F4] tw-rounded-[4px] tw-m-1">
                            <h4 class="tw-text-sm tw-text-[#474C54] tw-font-medium tw-mb-[2px]">${language.name}</h4>
                        </div>`
                    );
                });
            }

            // Update experiences
            $('#experience-list').empty();
            if (candidate.experiences && candidate.experiences.length > 0) {
                for (let i = candidate.experiences.length - 1; i >= 0; i--) {
                    const experience = candidate.experiences[i];
                    const experienceHTML = `
                        <li class="tw-text-sm tw-flex tw-flex-col tw-gap-3">
                            <div class="tw-flex tw-flex-col tw-gap-1">
                                <p class="tw-m-0 tw-text-sm tw-text-[#0066CC] tw-font-medium -tw-mt-1.5">
                                    ${experience.formatted_start || experience.start_date} - ${experience.formatted_end || experience.end_date || 'Present'}
                                </p>
                                <h4 class="tw-m-0 tw-text-sm tw-text-[#14181A] tw-font-medium">${experience.designation || 'N/A'}</h4>
                                <p class="tw-m-0 tw-text-sm tw-text-[#707A7D]">${experience.company || 'N/A'}${experience.department ? '/' + experience.department : ''}</p>
                            </div>
                            ${experience.responsibilities ? `<p class="tw-m-0 tw-text-sm tw-text-[#3C4649]">${experience.responsibilities}</p>` : ''}
                        </li>
                    `;
                    $('#experience-list').append(experienceHTML);
                }
            }

            // Update education
            $('#education-list').empty();
            if (candidate.educations && candidate.educations.length > 0) {
                for (let i = candidate.educations.length - 1; i >= 0; i--) {
                    const education = candidate.educations[i];
                    const educationHTML = `
                        <li class="tw-text-sm tw-flex tw-flex-col tw-gap-3">
                            <div class="tw-flex tw-flex-col tw-gap-1">
                                <p class="tw-m-0 tw-text-sm tw-text-[#0066CC] tw-font-medium -tw-mt-1.5">
                                    ${education.year || 'N/A'} - ${education.year_end || 'N/A'}
                                </p>
                                <h4 class="tw-m-0 tw-text-sm tw-text-[#14181A] tw-font-medium">${education.degree || 'N/A'}</h4>
                                <p class="tw-m-0 tw-text-sm tw-text-[#707A7D]">${education.level || 'N/A'}</p>
                            </div>
                            ${education.notes ? `<p class="tw-m-0 tw-text-sm tw-text-[#3C4649]">${education.notes}</p>` : ''}
                        </li>
                    `;
                    $('#education-list').append(educationHTML);
                }
            }

            // Update contact information
            $('#candidate_birth_date').html(candidate.birth_date || 'N/A');
            $('#candidate_nationality').html(data.contact_info?.country?.name || 'N/A');
            $('#candidate_marital_status').html(candidate.marital_status ? capitalizeFirstLetter(candidate.marital_status) : 'N/A');
            $('#candidate_gender').html(candidate.gender ? capitalizeFirstLetter(candidate.gender) : 'N/A');
            $('#candidate_experience').html(candidate.experience?.name || 'N/A');
            $('#candidate_education').html(candidate.education?.name || 'N/A');
            
            // Website
            if (candidate.website) {
                $('#candidate_website').attr('href', candidate.website).html(candidate.website);
            } else {
                $('#candidate_website').html('N/A').removeAttr('href');
            }
            
            // Location
            $('#candidate_location').html(candidate.exact_location || candidate.full_address || 'N/A');
            
            // Contact info
            $('#candidate_phone').html(data.contact_info?.phone || 'N/A');
            $('#candidate_seconday_phone').html(data.contact_info?.secondary_phone || 'N/A');
            $('#contact_info_email').html(data.contact_info?.email || 'N/A');
            
            // WhatsApp
            if (candidate.whatsapp_number) {
                $('#contact_whatsapp').attr('href', 'https://wa.me/' + candidate.whatsapp_number);
                $('#contact_whatsapp_part').removeClass('d-none');
            } else {
                $('#contact_whatsapp_part').addClass('d-none');
            }

            // Show the modal
            $('#candidate-profile-modal').modal('show');
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            Swal.fire('Error', 'Something went wrong while loading candidate profile!', 'error');
        }
    });
}

function sendEmailCandidate(username) {
    $('#candidate_username').val(username);
    $('#send_message_modal').modal('show');
}

function capitalizeFirstLetter(string) {
    return string ? string.charAt(0).toUpperCase() + string.slice(1) : '';
}
</script>
@endsection