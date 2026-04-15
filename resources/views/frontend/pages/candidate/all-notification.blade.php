@extends('frontend.layouts.app')

@section('title')
    {{ __('all_notification') }}
@endsection

@section('main')
    <div class="dashboard-wrapper">
        <div class="container">
            <div class="row">
                {{-- Sidebar --}}
                <x-website.candidate.sidebar />
                <div class="col-lg-9">
                    <div class="dashboard-right">
                        <div class="row d-flex justify-content-between p-2">
                            <div class="col-sm-12 col-md-6">
                                <h5 class="rt-mb-32">{{ __('all_notifications') }}</h5>
                            </div>
                            <div class="col-sm-12 col-md-6 d-flex justify-content-end">
                                <div class="sidebar-open-nav ml-3">
                                    <i class="ph-list"></i>
                                </div>
                            </div>
                        </div>
                        <div class="db-job-card-table">
                            @if ($notifications->count() > 0)
                                @foreach ($notifications as $noti)
                                    @if ($noti->type == 'App\Notifications\Website\Candidate\ApplyJobNotification')
                                        <div class="card jobcardStyle1 rt-mb-12">
                                            <div class="card-body">
                                                <div class="rt-single-icon-box">
                                                    <div class="iconbox-content">
                                                        <a href="{{ $noti->data['url2'] }}">
                                                            <li class="d-block">
                                                                <div class="rt-single-icon-box">
                                                                    <div class="icon-thumb rt-mr-16 text-primary-500">
                                                                        <svg width="40" height="40" fill="none"
                                                                            stroke="currentColor" viewBox="0 0 24 24"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path stroke-linecap="round"
                                                                                stroke-linejoin="round" stroke-width="2"
                                                                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                                                            </path>
                                                                        </svg>
                                                                    </div>
                                                                    <div class="iconbox-content">
                                                                        <div class="body-font-3 text-gray-700 rt-mb-4">
                                                                            {{ $noti->data['title2'] }}
                                                                        </div>
                                                                        <div class="body-font-4 text-gray-400">
                                                                            {{ $noti->created_at->diffForHumans() }}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    @if ($noti->type == 'App\Notifications\Website\Candidate\BookmarkJobNotification')
                                        <div class="card jobcardStyle1 rt-mb-12">
                                            <div class="card-body">
                                                <div class="rt-single-icon-box">
                                                    <div class="iconbox-content">
                                                        <a href="{{ $noti->data['url2'] }}">
                                                            <li class="d-block">
                                                                <div class="rt-single-icon-box">
                                                                    <div class="icon-thumb rt-mr-16 text-primary-500">
                                                                        <x-svg.bookmark-icon width="40" height="40" />
                                                                    </div>
                                                                    <div class="iconbox-content">
                                                                        <div class="body-font-3 text-gray-700 rt-mb-4">
                                                                            {{ $noti->data['title2'] }}
                                                                        </div>
                                                                        <div class="body-font-4 text-gray-400">
                                                                            {{ $noti->created_at->diffForHumans() }}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    @if ($noti->type == 'App\Notifications\Website\Candidate\RelatedJobNotification')
                                        <div class="card jobcardStyle1 rt-mb-12">
                                            <div class="card-body">
                                                <div class="rt-single-icon-box">
                                                    <div class="iconbox-content">
                                                        <a href="{{ $noti->data['url'] }}">
                                                            <li class="d-block">
                                                                <div class="rt-single-icon-box">
                                                                    <div class="icon-thumb rt-mr-16 text-primary-500">
                                                                        <svg width="40" height="40" fill="none"
                                                                            stroke="currentColor" viewBox="0 0 24 24"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path stroke-linecap="round"
                                                                                stroke-linejoin="round" stroke-width="2"
                                                                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                                                            </path>
                                                                        </svg>
                                                                    </div>
                                                                    <div class="iconbox-content">
                                                                        <div class="body-font-3 text-gray-700 rt-mb-4">
                                                                            {{ $noti->data['title'] }}
                                                                        </div>
                                                                        <div class="body-font-4 text-gray-400">
                                                                            {{ $noti->created_at->diffForHumans() }}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    @if ($noti->type == 'App\Notifications\Website\Company\CandidateBookmarkNotification')
                                        <div class="card jobcardStyle1 rt-mb-12">
                                            <div class="card-body">
                                                <div class="rt-single-icon-box">
                                                    <div class="iconbox-content">
                                                        <a href="{{ $noti->data['url'] }}">
                                                            <li class="d-block">
                                                                <div class="rt-single-icon-box">
                                                                    <div class="icon-thumb rt-mr-16 text-primary-500">
                                                                        <x-svg.bookmark-icon width="40" height="40" />
                                                                    </div>
                                                                    <div class="iconbox-content">
                                                                        <div class="body-font-3 text-gray-700 rt-mb-4">
                                                                            {{ $noti->data['title'] }}
                                                                        </div>
                                                                        <div class="body-font-4 text-gray-400">
                                                                            {{ $noti->created_at->diffForHumans() }}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    @if ($noti->type == 'App\Notifications\Website\Candidate\ApplicationStatusChangedNotification')
                                        <div class="card jobcardStyle1 rt-mb-12">
                                            <div class="card-body">
                                                <div class="rt-single-icon-box">
                                                    <div class="iconbox-content">
                                                        <a href="{{ $noti->data['url'] ?? route('candidate.dashboard') }}">
                                                            <li class="d-block">
                                                                <div class="rt-single-icon-box">
                                                                    <div class="icon-thumb rt-mr-16 text-success-500">
                                                                        <svg width="40" height="40" fill="none"
                                                                            stroke="currentColor" viewBox="0 0 24 24"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path stroke-linecap="round"
                                                                                stroke-linejoin="round" stroke-width="2"
                                                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                            </path>
                                                                        </svg>
                                                                    </div>
                                                                    <div class="iconbox-content">
                                                                        <div class="body-font-3 text-gray-700 rt-mb-4">
                                                                            {{ $noti->data['title'] ?? 'Application Status Updated' }}
                                                                        </div>
                                                                        <div class="body-font-4 text-gray-500 rt-mb-2">
                                                                            {{ $noti->data['message'] ?? 'Your application status has been updated' }}
                                                                        </div>
                                                                        @if(isset($noti->data['status']))
                                                                            <span class="badge bg-success-50 text-success-500">
                                                                                {{ $noti->data['status'] }}
                                                                            </span>
                                                                        @endif
                                                                        <div class="body-font-4 text-gray-400 rt-mt-2">
                                                                            {{ $noti->created_at->diffForHumans() }}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    @if ($noti->type == 'App\Notifications\Website\Candidate\CandidateHiredNotification')
                                        <div class="card jobcardStyle1 rt-mb-12">
                                            <div class="card-body">
                                                <div class="rt-single-icon-box">
                                                    <div class="iconbox-content">
                                                        <a href="{{ $noti->data['url'] ?? route('candidate.dashboard') }}">
                                                            <li class="d-block">
                                                                <div class="rt-single-icon-box">
                                                                    <div class="icon-thumb rt-mr-16 text-warning-500">
                                                                        <svg width="40" height="40" fill="none"
                                                                            stroke="currentColor" viewBox="0 0 24 24"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path stroke-linecap="round"
                                                                                stroke-linejoin="round" stroke-width="2"
                                                                                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z">
                                                                            </path>
                                                                        </svg>
                                                                    </div>
                                                                    <div class="iconbox-content">
                                                                        <div class="body-font-3 text-gray-700 rt-mb-4">
                                                                            {{ $noti->data['title'] ?? 'Congratulations! You are hired!' }}
                                                                        </div>
                                                                        <div class="body-font-4 text-gray-500 rt-mb-2">
                                                                            {{ $noti->data['message'] ?? 'You have been hired for this position' }}
                                                                        </div>
                                                                        <span class="badge bg-warning-50 text-warning-500">
                                                                            HIRED
                                                                        </span>
                                                                        <div class="body-font-4 text-gray-400 rt-mt-2">
                                                                            {{ $noti->created_at->diffForHumans() }}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    @if ($noti->type == 'App\Notifications\Website\Candidate\ProjectAssignedNotification')
                                        <div class="card jobcardStyle1 rt-mb-12">
                                            <div class="card-body">
                                                <div class="rt-single-icon-box">
                                                    <div class="iconbox-content">
                                                        <a href="{{ route('candidate.dashboard') }}">
                                                            <li class="d-block">
                                                                <div class="rt-single-icon-box">
                                                                    <div class="icon-thumb rt-mr-16 text-success-500">
                                                                        <svg width="40" height="40" fill="none"
                                                                            stroke="currentColor" viewBox="0 0 24 24"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path stroke-linecap="round"
                                                                                stroke-linejoin="round" stroke-width="2"
                                                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                                            </path>
                                                                        </svg>
                                                                    </div>
                                                                    <div class="iconbox-content">
                                                                        <div class="body-font-3 text-gray-700 rt-mb-4">
                                                                            {{ $noti->data['message'] ?? 'Project Assignment' }}
                                                                        </div>
                                                                        <div class="body-font-4 text-gray-500 rt-mb-2">
                                                                            <strong>Project:</strong> {{ $noti->data['project_name'] ?? 'Unknown Project' }}<br>
                                                                            <strong>Job:</strong> {{ $noti->data['job_title'] ?? 'Unknown Job' }}<br>
                                                                            <strong>Company:</strong> {{ $noti->data['company_name'] ?? 'Unknown Company' }}
                                                                        </div>
                                                                        <span class="badge bg-success-50 text-success-500">
                                                                            PROJECT ASSIGNED
                                                                        </span>
                                                                        <div class="body-font-4 text-gray-400 rt-mt-2">
                                                                            {{ $noti->created_at->diffForHumans() }}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            @else
                                <x-not-found message="{{ __('no_data_found') }}" />
                            @endif
                        </div>
                        <div class="rt-pt-12">
                            @if ($notifications->total() > $notifications->count())
                                <nav>
                                    {{ $notifications->links('vendor.pagination.frontend') }}
                                </nav>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="dashboard-footer text-center body-font-4 text-gray-500">
            <x-website.footer-copyright />
        </div>
    </div>
@endsection
