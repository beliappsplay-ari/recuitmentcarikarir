@extends('backend.layouts.app')

@section('title')
    {{ __('Project Details') }}
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title line-height-36">{{ __('Project Details') }}: {{ $project->name }}</h3>
                        <a href="{{ route('admin.projects.index') }}"
                            class="btn bg-primary float-right d-flex align-items-center justify-content-center">
                            <i class="fas fa-arrow-left mr-1"></i>
                            {{ __('Back') }}
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="30%">{{ __('Name') }}:</th>
                                        <td>{{ $project->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('Status') }}:</th>
                                        <td>
                                            @if ($project->status == 'active')
                                                <span class="badge badge-success">{{ __('Active') }}</span>
                                            @else
                                                <span class="badge badge-danger">{{ __('Inactive') }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('Jobs Count') }}:</th>
                                        <td><span class="badge badge-info">{{ $project->jobs->count() }} Jobs</span></td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('Created At') }}:</th>
                                        <td>{{ $project->created_at->format('M d, Y - H:i A') }}</td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('Updated At') }}:</th>
                                        <td>{{ $project->updated_at->format('M d, Y - H:i A') }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><strong>{{ __('Description') }}:</strong></label>
                                    <p class="text-muted">{{ $project->description ?: __('No description available') }}</p>
                                </div>
                            </div>
                        </div>

                        @if($project->jobs->count() > 0)
                            <hr>
                            <h4>{{ __('Jobs in this Project') }}</h4>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __('Job Title') }}</th>
                                            <th>{{ __('Company') }}</th>
                                            <th>{{ __('Applications') }}</th>
                                            <th>{{ __('Status') }}</th>
                                            <th>{{ __('Created') }}</th>
                                            <th>{{ __('Action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($project->jobs as $job)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <strong>{{ $job->title }}</strong>
                                                </td>
                                                <td>{{ $job->company_name ?? ($job->company ? $job->company->name : 'N/A') }}</td>
                                                <td>
                                                    <span class="badge badge-info">{{ $job->applied_jobs_count ?? 0 }}</span>
                                                </td>
                                                <td>
                                                    @if($job->status == 'active')
                                                        <span class="badge badge-success">Active</span>
                                                    @else
                                                        <span class="badge badge-secondary">{{ ucfirst($job->status) }}</span>
                                                    @endif
                                                </td>
                                                <td>{{ $job->created_at->format('M d, Y') }}</td>
                                                <td>
                                                    <a href="{{ route('admin.job.show', $job->id) }}" class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
