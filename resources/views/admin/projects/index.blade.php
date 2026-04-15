@extends('backend.layouts.app')

@section('title')
    {{ __('Projects') }}
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title line-height-36">{{ __('Projects') }}</h3>
                        <a href="{{ route('admin.projects.create') }}"
                            class="btn bg-primary float-right d-flex align-items-center justify-content-center">
                            <i class="fas fa-plus mr-1"></i>
                            {{ __('Create Project') }}
                        </a>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover text-nowrap table-bordered">
                            <thead class="text-center">
                                <tr>
                                    <th width="5%">#</th>
                                    <th>{{ __('Name') }}</th>
                                    <th>{{ __('Description') }}</th>
                                    <th>{{ __('Jobs Count') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Created At') }}</th>
                                    <th width="10%">{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                @forelse ($projects as $project)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <h5>{{ $project->name }}</h5>
                                        </td>
                                        <td>
                                            <p>{{ Str::limit($project->description, 50) }}</p>
                                        </td>
                                        <td>
                                            <span class="badge badge-info">{{ $project->jobs_count }} Jobs</span>
                                        </td>
                                        <td>
                                            @if ($project->status == 'active')
                                                <span class="badge badge-pill badge-success">{{ __('Active') }}</span>
                                            @else
                                                <span class="badge badge-pill badge-danger">{{ __('Inactive') }}</span>
                                            @endif
                                        </td>
                                        <td>{{ date('M d, Y', strtotime($project->created_at)) }}</td>
                                        <td>
                                            <a href="{{ route('admin.projects.show', $project->id) }}"
                                                class="btn bg-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.projects.edit', $project->id) }}"
                                                class="btn bg-secondary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.projects.destroy', $project->id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('{{ __('Are you sure?') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn bg-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            <x-not-found word="Project" route="admin.projects.create" />
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($projects->total() > $projects->count())
                        <div class="card-footer">
                            <div class="d-flex justify-content-center">
                                {{ $projects->links() }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
