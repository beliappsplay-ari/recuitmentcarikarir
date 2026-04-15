@extends('backend.layouts.app')
@section('title')
    {{ __('Visitor Details') }}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title line-height-36">{{ __('Visitor Details') }}</h3>
                        <div class="float-right">
                            <a href="{{ route('admin.visitor-analytics.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> {{ __('Back to Analytics') }}
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5>{{ __('Visitor Information') }}</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>{{ __('Visit Time:') }}</strong></td>
                                        <td>{{ $analytic->formatted_visited_at }} ({{ $analytic->visited_at_jakarta->diffForHumans() }})</td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('IP Address:') }}</strong></td>
                                        <td><code>{{ $analytic->ip_address }}</code></td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('Visitor:') }}</strong></td>
                                        <td>
                                            @if($analytic->is_guest)
                                                <span class="badge badge-secondary">{{ __('Guest') }}</span>
                                            @else
                                                {{ $analytic->username }}
                                                <span class="badge badge-{{ $analytic->user_role == 'admin' ? 'danger' : ($analytic->user_role == 'company' ? 'warning' : 'info') }}">
                                                    {{ ucfirst($analytic->user_role) }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('Session ID:') }}</strong></td>
                                        <td><code>{{ $analytic->session_id }}</code></td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('Location:') }}</strong></td>
                                        <td>
                                            {{ $analytic->city ? $analytic->city . ', ' : '' }}{{ $analytic->country ?: 'Unknown' }}
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h5>{{ __('Technical Information') }}</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>{{ __('Browser:') }}</strong></td>
                                        <td>{{ $analytic->browser }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('Operating System:') }}</strong></td>
                                        <td>{{ $analytic->operating_system }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('User Agent:') }}</strong></td>
                                        <td><small>{{ $analytic->user_agent }}</small></td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('Response Status:') }}</strong></td>
                                        <td>
                                            <span class="badge badge-{{ $analytic->response_status >= 400 ? 'danger' : ($analytic->response_status >= 300 ? 'warning' : 'success') }}">
                                                {{ $analytic->response_status }}
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-12">
                                <h5>{{ __('Request Information') }}</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>{{ __('URL:') }}</strong></td>
                                        <td><a href="{{ $analytic->url }}" target="_blank">{{ $analytic->url }}</a></td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('HTTP Method:') }}</strong></td>
                                        <td>
                                            <span class="badge badge-{{ $analytic->method == 'GET' ? 'success' : ($analytic->method == 'POST' ? 'primary' : 'secondary') }}">
                                                {{ $analytic->method }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('Referer:') }}</strong></td>
                                        <td>
                                            @if($analytic->referer)
                                                <a href="{{ $analytic->referer }}" target="_blank">{{ $analytic->referer }}</a>
                                            @else
                                                <em class="text-muted">{{ __('Direct Visit') }}</em>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        @if($analytic->request_data)
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <h5>{{ __('Request Data') }}</h5>
                                <pre class="bg-light p-3 rounded"><code>{{ json_encode($analytic->request_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</code></pre>
                            </div>
                        </div>
                        @endif

                        @if($analytic->user)
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <h5>{{ __('User Details') }}</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>{{ __('User ID:') }}</strong></td>
                                        <td>{{ $analytic->user->id }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('Name:') }}</strong></td>
                                        <td>{{ $analytic->user->name }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('Email:') }}</strong></td>
                                        <td>{{ $analytic->user->email }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>{{ __('Registration Date:') }}</strong></td>
                                        <td>{{ $analytic->user->created_at->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('style')
    <style>
        .line-height-36 { line-height: 36px; }
        .table td { padding: 0.5rem 0.75rem; }
        pre code { color: #495057; }
        .badge { font-size: 0.9em; }
    </style>
@endsection