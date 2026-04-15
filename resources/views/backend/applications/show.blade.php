@extends('backend.layouts.app')
@section('title')
    {{ __('Manage Applications') }} - {{ $job->title }}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="card-title line-height-36">{{ __('Applications for') }}: {{ $job->title }}</h3>
                                <p class="text-muted mb-0">{{ __('Company') }}: {{ $job->company->name }}</p>
                            </div>
                            <a href="{{ route('applications.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> {{ __('Back to Jobs') }}
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @php
                            // Collect all applications from all groups
                            $allApplications = collect();
                            foreach($application_groups as $group) {
                                foreach($group->applications as $application) {
                                    $application->current_stage = $group;
                                    $allApplications->push($application);
                                }
                            }
                        @endphp

                        @if($allApplications->count() > 0)
                            <!-- Applications Table -->
                            <div class="table-responsive">
                                <table class="table table-hover" id="applicationsTable">
                                    <thead>
                                        <tr>
                                            <th width="60px">{{ __('Photo') }}</th>
                                            <th>{{ __('Candidate Name') }}</th>
                                            <th>{{ __('Profession') }}</th>
                                            <th>{{ __('Applied Date') }}</th>
                                            <th>{{ __('Current Stage') }}</th>
                                            <th width="150px">{{ __('Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($allApplications as $application)
                                            <tr>
                                                <td>
                                                    <div class="candidate-avatar">
                                                        @if($application->candidate->user->image)
                                                            <img src="{{ asset($application->candidate->user->image) }}" 
                                                                 alt="{{ $application->candidate->user->name }}"
                                                                 class="rounded-circle" 
                                                                 style="width: 40px; height: 40px; object-fit: cover;">
                                                        @else
                                                            <div class="avatar-placeholder rounded-circle d-flex align-items-center justify-content-center" 
                                                                 style="width: 40px; height: 40px; background-color: #007bff; color: white; font-weight: bold;">
                                                                {{ substr($application->candidate->user->name, 0, 1) }}
                                                            </div>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>
                                                    <h6 class="mb-1">{{ $application->candidate->user->name }}</h6>
                                                    <small class="text-muted">{{ $application->candidate->user->email }}</small>
                                                </td>
                                                <td>
                                                    {{ $application->candidate->profession->name ?? __('No profession') }}
                                                </td>
                                                <td>
                                                    {{ $application->created_at->format('M d, Y') }}
                                                </td>
                                                <td>
                                                    <select class="form-select form-select-sm stage-dropdown" 
                                                            data-application-id="{{ $application->id }}"
                                                            data-job-id="{{ $job->id }}">
                                                        @foreach($application_groups as $group)
                                                            <option value="{{ $group->id }}" 
                                                                    {{ $application->current_stage->id == $group->id ? 'selected' : '' }}>
                                                                {{ $group->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button type="button" 
                                                                class="btn btn-sm btn-outline-primary"
                                                                onclick="showCandidateDetails({{ $application->candidate->id }})"
                                                                title="{{ __('View Details') }}">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        @if($application->resume)
                                                            <button type="button"
                                                                    class="btn btn-sm btn-outline-success"
                                                                    onclick="downloadResume({{ $application->resume->id }})"
                                                                    title="{{ __('Download Resume') }}">
                                                                <i class="fas fa-download"></i>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Stage Summary -->
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h5>{{ __('Stage Summary') }}</h5>
                                    <div class="row">
                                        @foreach($application_groups as $group)
                                            <div class="col-md-2 mb-3">
                                                <div class="card text-center stage-summary-card" data-stage-id="{{ $group->id }}">
                                                    <div class="card-body py-3">
                                                        <h5 class="card-title mb-1">{{ $group->applications->count() }}</h5>
                                                        <p class="card-text small text-muted mb-0">{{ $group->name }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="text-center">
                                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                <h5>{{ __('No applications found for this job') }}</h5>
                                <p class="text-muted">{{ __('Applications will appear here when candidates apply to this job.') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Candidate Details Modal -->
    <div class="modal fade" id="candidateDetailsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('Candidate Details') }}</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="candidateDetailsContent">
                    <!-- Content will be loaded via AJAX -->
                </div>
            </div>
        </div>
    </div>
@endsection

@section('style')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">

<style>
    .line-height-36 {
        line-height: 36px;
    }
    
    .stage-dropdown {
        min-width: 140px;
    }
    
    .table th {
        border-top: none;
        font-weight: 600;
        background-color: #f8f9fa;
    }
    
    .candidate-avatar img {
        width: 40px;
        height: 40px;
        object-fit: cover;
    }
    
    .avatar-placeholder {
        width: 40px;
        height: 40px;
        background-color: #007bff;
        color: white;
        font-weight: bold;
        font-size: 14px;
    }
    
    .btn-group .btn {
        margin-right: 2px;
    }
    
    .btn-group .btn:last-child {
        margin-right: 0;
    }

    .card-body.py-3 {
        padding: 1rem 1.25rem !important;
    }

    .stage-summary-card {
        transition: all 0.3s ease;
    }

    .stage-summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    /* DataTables customization */
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        margin-top: 10px;
        margin-bottom: 10px;
    }

    .dataTables_wrapper .dataTables_filter {
        float: right;
    }

    .dataTables_wrapper .dataTables_length {
        float: left;
    }
</style>
@endsection

@section('script')
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialize DataTable
        $('#applicationsTable').DataTable({
            responsive: true,
            pageLength: 25,
            order: [[3, 'desc']], // Order by applied date
            columnDefs: [
                { orderable: false, targets: [0, 5] }, // Disable sorting on photo and actions columns
            ],
            language: {
                search: "{{ __('Search candidates') }}:",
                lengthMenu: "{{ __('Show') }} _MENU_ {{ __('entries') }}",
                info: "{{ __('Showing') }} _START_ {{ __('to') }} _END_ {{ __('of') }} _TOTAL_ {{ __('applications') }}",
                paginate: {
                    previous: "{{ __('Previous') }}",
                    next: "{{ __('Next') }}"
                }
            }
        });
        
        // Handle stage dropdown change
        $('.stage-dropdown').on('change', function() {
            const applicationId = $(this).data('application-id');
            const jobId = $(this).data('job-id');
            const newStageId = $(this).val();
            const dropdown = $(this);
            const originalValue = dropdown.data('original-value') || dropdown.val();
            
            // Store original value for rollback
            dropdown.data('original-value', originalValue);
            
            // Show loading state
            dropdown.prop('disabled', true);
            
            updateApplicationStage(applicationId, newStageId, jobId)
                .then(() => {
                    // Update the original value after successful update
                    dropdown.data('original-value', newStageId);
                    
                    // Update stage summary counts
                    updateStageSummary();
                    
                    // Show success message
                    toastr.success('{{ __("Application stage updated successfully") }}');
                    
                    // Optional: Log database state for debugging
                    console.log('Stage update completed for application ID:', applicationId);
                })
                .catch(error => {
                    // Revert to original value
                    dropdown.val(originalValue);
                    
                    // Show error message
                    toastr.error('{{ __("Failed to update application stage") }}');
                    console.error('Error:', error);
                })
                .finally(() => {
                    // Re-enable dropdown
                    dropdown.prop('disabled', false);
                });
        });
        
        // Store original values for all dropdowns
        $('.stage-dropdown').each(function() {
            $(this).data('original-value', $(this).val());
        });
    });
    
    function updateApplicationStage(applicationId, newStageId, jobId) {
        console.log('Updating application stage:', {
            applicationId: applicationId,
            newStageId: newStageId,
            jobId: jobId
        });
        
        return fetch('{{ route("applications.update.stage") }}', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                application_id: parseInt(applicationId),
                stage_id: parseInt(newStageId)
            })
        })
        .then(response => {
            if (!response.ok) {
                return response.text().then(text => {
                    console.error('Server response:', text);
                    throw new Error('Network response was not ok: ' + response.status);
                });
            }
            return response.json();
        })
        .then(data => {
            console.log('Update successful:', data);
            return data;
        })
        .catch(error => {
            console.error('Update failed:', error);
            throw error;
        });
    }
    
    function updateStageSummary() {
        // Count applications in each stage
        const stageCounts = {};
        
        $('.stage-dropdown').each(function() {
            const stageId = $(this).val();
            const stageName = $(this).find('option:selected').text();
            
            if (!stageCounts[stageId]) {
                stageCounts[stageId] = {
                    name: stageName,
                    count: 0
                };
            }
            stageCounts[stageId].count++;
        });
        
        // Update the summary cards (if they exist)
        Object.keys(stageCounts).forEach(stageId => {
            const card = $(`.stage-summary-card[data-stage-id="${stageId}"]`);
            if (card.length) {
                card.find('.card-title').text(stageCounts[stageId].count);
            }
        });
    }
    
    function showCandidateDetails(candidateId) {
        $('#candidateDetailsContent').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');
        $('#candidateDetailsModal').modal('show');
        
        fetch(`{{ route('applications.candidate.details', '') }}/${candidateId}`)
            .then(response => response.json())
            .then(data => {
                let html = `
                    <div class="row">
                        <div class="col-md-4">
                            <div class="text-center">
                                ${data.user.image ? 
                                    `<img src="${data.user.image}" class="rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover;">` :
                                    `<div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; background: #007bff; color: white; font-size: 48px; font-weight: bold;">${data.user.name.charAt(0)}</div>`
                                }
                                <h5>${data.user.name}</h5>
                                <p class="text-muted">${data.user.email}</p>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <h6>Contact Information</h6>
                            <p><strong>Email:</strong> ${data.contact_info ? data.contact_info.email : 'N/A'}</p>
                            <p><strong>Phone:</strong> ${data.contact_info ? data.contact_info.phone : 'N/A'}</p>
                            
                            <h6 class="mt-3">Experience</h6>
                            ${data.experiences && data.experiences.length > 0 ? 
                                data.experiences.map(exp => `
                                    <div class="mb-2">
                                        <strong>${exp.designation || 'N/A'}</strong> at ${exp.company || 'N/A'}<br>
                                        <small class="text-muted">${exp.formatted_start || exp.start_date || 'N/A'} - ${exp.currently_working ? 'Present' : (exp.formatted_end || exp.end_date || 'N/A')}</small>
                                    </div>
                                `).join('') : 
                                '<p>No experience data available</p>'
                            }
                            
                            <h6 class="mt-3">Education</h6>
                            ${data.educations && data.educations.length > 0 ? 
                                data.educations.map(edu => `
                                    <div class="mb-2">
                                        <strong>${edu.degree || edu.level || 'N/A'}</strong><br>
                                        <small class="text-muted">${edu.year || 'N/A'} - ${edu.year_end || 'Present'}</small>
                                    </div>
                                `).join('') : 
                                '<p>No education data available</p>'
                            }
                            
                            <h6 class="mt-3">Skills</h6>
                            ${data.skills && data.skills.length > 0 ? 
                                data.skills.map(skill => `<span class="badge badge-secondary mr-1">${skill.name}</span>`).join('') : 
                                '<p>No skills data available</p>'
                            }
                        </div>
                    </div>
                `;
                $('#candidateDetailsContent').html(html);
            })
            .catch(error => {
                $('#candidateDetailsContent').html('<div class="alert alert-danger">Failed to load candidate details</div>');
            });
    }
    
    function downloadResume(resumeId) {
        // Implement resume download functionality
        window.open(`/resume/download/${resumeId}`, '_blank');
    }
</script>
@endsection