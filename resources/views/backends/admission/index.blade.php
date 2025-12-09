@extends('backends.layouts.app')

@section('title', 'Admission Notices')

@section('content')
<div class="container-fluid px-4">
    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-graduation-cap me-1"></i>
                    Admission Notices
                </div>
                <div>
                    <a href="{{ route('admin.admission.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus-circle me-1"></i> Create New Notice
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <div class="table-responsive">
            <table class="table table-striped table-hover">
            <thead>
                        <tr>
                            <th>Title</th>
                            <th>Slug</th>
                            <th>Faculty</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="width: 150px">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($admissions as $admission)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($admission->attachment)
                                    <i class="fas fa-paperclip text-muted me-2"></i>
                                    @endif
                                    {{ $admission->title }}
                                </div>
                            </td>
                            <td><code>{{ Str::limit($admission->slug, 30) }}</code></td>
                            <td>{{ $admission->faculty?->name ?? 'N/A' }}</td>
                            <td>{{ $admission->start_date->format('M d, Y') }}</td>
                            <td>{{ $admission->end_date?->format('M d, Y') ?? 'Open' }}</td>
                            <td class="text-center">
                                <span class="badge bg-{{ $admission->status ? 'success' : 'warning' }}">
                                    {{ $admission->status ? 'Active' : 'Draft' }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.admission.show', $admission) }}" class="btn btn-info btn-sm">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.admission.edit', $admission) }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                
                                <form action="{{ route('admin.admission.destroy', $admission) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this admission?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i> No admission notices found
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-3">
                {{ $admissions->links() }}
            </div>
        </div>
    </div>
</div>
@endsection