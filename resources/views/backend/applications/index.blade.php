@extends('backend.layouts.app')
@section('title')
    {{ __('Job Applications Management') }}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title line-height-36">{{ __('Job Applications Management') }}</h3>
                    </div>
                    <div class="card-body">
                        <!-- Filters -->
                        <form method="GET" action="{{ route('applications.index') }}">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>{{ __('Search') }}</label>
                                        <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="{{ __('Search jobs or companies') }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>{{ __('Company') }}</label>
                                        <select name="company" class="form-control">
                                            <option value="">{{ __('All Companies') }}</option>
                                            @foreach($companies as $company)
                                                <option value="{{ $company->id }}" {{ request('company') == $company->id ? 'selected' : '' }}>
                                                    {{ $company->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>{{ __('Status') }}</label>
                                        <select name="status" class="form-control">
                                            <option value="">{{ __('All Status') }}</option>
                                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>{{ __('Active') }}</option>
                                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <div>
                                            <button type="submit" class="btn btn-primary">{{ __('Filter') }}</button>
                                            <a href="{{ route('applications.index') }}" class="btn btn-secondary">{{ __('Reset') }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        
                        <!-- Jobs Table -->
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>{{ __('Job Title') }}</th>
                                        <th>{{ __('Company') }}</th>
                                        <th>{{ __('Applications') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Created') }}</th>
                                        <th>{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($jobs as $job)
                                        <tr>
                                            <td>
                                                <strong>{{ $job->title }}</strong>
                                                @if($job->featured)
                                                    <span class="badge badge-warning">{{ __('Featured') }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $job->company->name ?? 'N/A' }}</td>
                                            <td>
                                                <span class="badge badge-info">
                                                    {{ $job->applied_jobs_count }} {{ __('Applications') }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($job->status)
                                                    <span class="badge badge-success">{{ __('Active') }}</span>
                                                @else
                                                    <span class="badge badge-danger">{{ __('Inactive') }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $job->created_at->format('M d, Y') }}</td>
                                            <td>
                                                @if($job->applied_jobs_count > 0)
                                                    <a href="{{ route('applications.show', $job->id) }}" class="btn btn-primary btn-sm">
                                                        <i class="fas fa-users"></i> {{ __('Manage Applications') }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">{{ __('No Applications') }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">{{ __('No jobs found') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        {{ $jobs->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('style')
<style>
    .line-height-36 {
        line-height: 36px;
    }
</style>
@endsection