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
                                        <th>{{ __('Candidate') }}</th>
                                        <th>{{ __('Job') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th width="140px">{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($application_groups as $group)
                                        @foreach($group->applications as $application)
                                            <tr>
                                                <td class="job-info-cell">
                                                    <div class="d-flex align-items-center">
                                                        <div class="ms-3">
                                                            <h6 class="mb-0 text-wrap">{{ $application->candidate->user->name }}</h6>
                                                            <p class="text-muted mb-0 text-wrap">
                                                                {{ $application->candidate->profession->name ?? '' }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="text-wrap" style="max-width: 150px;">
                                                        {{ $application->job->title }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <select class="select2-taggable w-100-p" 
                                                            onchange="updateStatus({{ $application->id }}, this.value)">
                                                        @foreach($application_groups as $status_group)
                                                            <option value="{{ $status_group->id }}" 
                                                                {{ $application->application_group_id == $status_group->id ? 'selected' : '' }}>
                                                                {{ $status_group->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                <div class="d-flex gap-2">
                                                    <button type="button" 
                                                        onclick="showCandidateProfileModal('{{ $application->candidate->user->username }}')">
                                                    <x-svg.user-round-icon />                                                        
                                                    </button>                                                    
                                                    <button type="button"
                                                        onclick="downloadCv({{ $application->candidate_resume_id }})">
                                                        <x-svg.download-icon />
                                                    </button>
                                                </div>
                                            </td>
                                            </tr>
                                        @endforeach
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">
                                                <x-svg.not-found-icon />
                                                <p class="mt-4">{{ __('no_data_found') }}</p>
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
    .status-select {
        min-width: 140px;
    }
    .table td {
        vertical-align: middle;
        padding: 0.75rem;
    }
    .job-info-cell {
        max-width: 300px;
        min-width: 200px;
    }
    .text-wrap {
        white-space: normal;
        word-wrap: break-word;
    }
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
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
        url: "{{ route('website.candidate.application.profile.details') }}",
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
            let candidate = data.candidate;
            
            // Update modal content
            $('.candidate-profile-info h2').html(data.name || '');
            $('#candidate_image').attr("src", candidate.photo || '');
            $('.candidate-profile-info h4').html(candidate.profession ? capitalizeFirstLetter(candidate.profession.name) : '');
            $('.biography p').html(candidate.bio || '');

            // ... rest of the modal update code ...
            
            $('#candidate-profile-modal').modal('show');
        },
        error: function(error) {
            Swal.fire('Error', 'Something Went Wrong!', 'error');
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