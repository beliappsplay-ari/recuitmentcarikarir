@extends('backend.layouts.app')
@section('title')
    {{ __('Visitor Analytics') }}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title line-height-36">{{ __('Visitor Analytics') }}</h3>
                        <div class="float-right">
                            <form method="GET" action="{{ route('admin.visitor-analytics.export') }}" class="d-inline">
                                @foreach(request()->all() as $key => $value)
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endforeach
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-download"></i> {{ __('Export CSV') }}
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Statistics Cards -->
                        <div class="row mb-4">
                            <div class="col-md-2">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <h4>{{ number_format($stats['total_visits']) }}</h4>
                                        <small>{{ __('Total Visits') }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <h4>{{ number_format($stats['unique_visitors']) }}</h4>
                                        <small>{{ __('Unique Visitors') }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h4>{{ number_format($stats['registered_users']) }}</h4>
                                        <small>{{ __('Registered Users') }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="card bg-warning text-white">
                                    <div class="card-body text-center">
                                        <h4>{{ number_format($stats['guest_visits']) }}</h4>
                                        <small>{{ __('Guest Visits') }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="card bg-dark text-white">
                                    <div class="card-body text-center">
                                        <h4>{{ number_format($stats['today_visits']) }}</h4>
                                        <small>{{ __('Today') }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="card bg-secondary text-white">
                                    <div class="card-body text-center">
                                        <h4>{{ number_format($stats['this_month_visits']) }}</h4>
                                        <small>{{ __('This Month') }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Filters -->
                        <form method="GET" action="{{ route('admin.visitor-analytics.index') }}">
                            <div class="row mb-3">
                                <div class="col-md-2">
                                    <label class="form-label">{{ __('Date From') }}</label>
                                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">{{ __('Date To') }}</label>
                                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">{{ __('User Type') }}</label>
                                    <select name="user_type" class="form-control">
                                        <option value="">{{ __('All') }}</option>
                                        <option value="guest" {{ request('user_type') == 'guest' ? 'selected' : '' }}>{{ __('Guest') }}</option>
                                        <option value="candidate" {{ request('user_type') == 'candidate' ? 'selected' : '' }}>{{ __('Candidate') }}</option>
                                        <option value="company" {{ request('user_type') == 'company' ? 'selected' : '' }}>{{ __('Company') }}</option>
                                        <option value="admin" {{ request('user_type') == 'admin' ? 'selected' : '' }}>{{ __('Admin') }}</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">{{ __('IP Address') }}</label>
                                    <input type="text" name="ip_address" class="form-control" value="{{ request('ip_address') }}" placeholder="Search IP...">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">{{ __('URL') }}</label>
                                    <input type="text" name="url" class="form-control" value="{{ request('url') }}" placeholder="Search URL...">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">{{ __('Per Page') }}</label>
                                    <select name="per_page" class="form-control">
                                        <option value="25" {{ request('per_page') == '25' ? 'selected' : '' }}>25</option>
                                        <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50</option>
                                        <option value="100" {{ request('per_page') == '100' ? 'selected' : '' }}>100</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search"></i> {{ __('Filter') }}
                                    </button>
                                    <a href="{{ route('admin.visitor-analytics.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-undo"></i> {{ __('Reset') }}
                                    </a>
                                </div>
                            </div>
                        </form>

                        <!-- Analytics Table -->
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>
                                            <a href="{{ route('admin.visitor-analytics.index', array_merge(request()->all(), ['sort_by' => 'visited_at', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}">
                                                {{ __('Visit Time') }}
                                                @if(request('sort_by') == 'visited_at')
                                                    <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                                @endif
                                            </a>
                                        </th>
                                        <th>
                                            <a href="{{ route('admin.visitor-analytics.index', array_merge(request()->all(), ['sort_by' => 'ip_address', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}">
                                                {{ __('IP Address') }}
                                                @if(request('sort_by') == 'ip_address')
                                                    <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                                @endif
                                            </a>
                                        </th>
                                        <th>
                                            <a href="{{ route('admin.visitor-analytics.index', array_merge(request()->all(), ['sort_by' => 'username', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}">
                                                {{ __('Visitor') }}
                                                @if(request('sort_by') == 'username')
                                                    <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                                @endif
                                            </a>
                                        </th>
                                        <th>{{ __('Role') }}</th>
                                        <th>
                                            <a href="{{ route('admin.visitor-analytics.index', array_merge(request()->all(), ['sort_by' => 'url', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}">
                                                {{ __('URL') }}
                                                @if(request('sort_by') == 'url')
                                                    <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                                @endif
                                            </a>
                                        </th>
                                        <th>{{ __('Browser') }}</th>
                                        <th>{{ __('Location') }}</th>
                                        <th>
                                            <a href="{{ route('admin.visitor-analytics.index', array_merge(request()->all(), ['sort_by' => 'response_status', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}">
                                                {{ __('Status') }}
                                                @if(request('sort_by') == 'response_status')
                                                    <i class="fas fa-sort-{{ request('sort_order') == 'asc' ? 'up' : 'down' }}"></i>
                                                @endif
                                            </a>
                                        </th>
                                        <th>{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($analytics as $analytic)
                                        <tr>
                                            <td>
                                                <span title="{{ $analytic->formatted_visited_at }}">
                                                    {{ $analytic->short_formatted_visited_at }}
                                                </span>
                                            </td>
                                            <td>
                                                <code>{{ $analytic->ip_address }}</code>
                                            </td>
                                            <td>
                                                @if($analytic->is_guest)
                                                    <span class="badge badge-secondary">{{ __('Guest') }}</span>
                                                @else
                                                    <a href="{{ $analytic->user ? '#' : '#' }}" class="text-primary">
                                                        {{ $analytic->username }}
                                                    </a>
                                                @endif
                                            </td>
                                            <td>
                                                @if($analytic->user_role)
                                                    <span class="badge badge-{{ $analytic->user_role == 'admin' ? 'danger' : ($analytic->user_role == 'company' ? 'warning' : 'info') }}">
                                                        {{ ucfirst($analytic->user_role) }}
                                                    </span>
                                                @else
                                                    <span class="badge badge-light">{{ __('Guest') }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <small title="{{ $analytic->url }}">
                                                    {{ Str::limit(parse_url($analytic->url, PHP_URL_PATH), 30) }}
                                                </small>
                                            </td>
                                            <td>
                                                <small>{{ $analytic->browser }} / {{ $analytic->operating_system }}</small>
                                            </td>
                                            <td>
                                                <small>
                                                    {{ $analytic->city ? $analytic->city . ', ' : '' }}{{ $analytic->country ?: 'Unknown' }}
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $analytic->response_status >= 400 ? 'danger' : ($analytic->response_status >= 300 ? 'warning' : 'success') }}">
                                                    {{ $analytic->response_status }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.visitor-analytics.show', $analytic->id) }}" class="btn btn-sm btn-info" title="{{ __('View Details') }}">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="fas fa-chart-line fa-3x mb-3"></i>
                                                    <p>{{ __('No visitor data found') }}</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="text-muted">
                                {{ __('Showing :from to :to of :total results', [
                                    'from' => $analytics->firstItem() ?: 0,
                                    'to' => $analytics->lastItem() ?: 0,
                                    'total' => $analytics->total()
                                ]) }}
                            </div>
                            <div>
                                {{ $analytics->links() }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Cleanup Section -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">{{ __('Data Management') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            {{ __('Use this feature to clean up old analytics data. This action cannot be undone.') }}
                        </div>
                        <form method="POST" action="{{ route('admin.visitor-analytics.cleanup') }}" onsubmit="return confirm('{{ __('Are you sure you want to delete old analytics data? This cannot be undone.') }}')">
                            @csrf
                            @method('DELETE')
                            <div class="form-group">
                                <label>{{ __('Delete records older than:') }}</label>
                                <div class="input-group" style="max-width: 300px;">
                                    <input type="number" name="older_than_days" class="form-control" value="90" min="1" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text">{{ __('days') }}</span>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> {{ __('Delete Old Data') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('style')
    <style>
        .line-height-36 { line-height: 36px; }
        .card h4 { margin-bottom: 0; }
        .table th a { color: inherit; text-decoration: none; }
        .table th a:hover { color: #007bff; }
        .badge { font-size: 0.8em; }
        code { color: #495057; background-color: #f8f9fa; }
    </style>
@endsection

@section('script')
    <script>
        // Auto-refresh every 30 seconds if no filters are applied
        @if(!request()->hasAny(['date_from', 'date_to', 'user_type', 'ip_address', 'url']))
            setTimeout(function() {
                if (document.hidden === false) {
                    window.location.reload();
                }
            }, 30000);
        @endif

        // Enable tooltips
        $(function () {
            $('[title]').tooltip();
        });
    </script>
@endsection