@extends('backends.layouts.app')

@section('title', 'All Entrance Exams')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0">All Entrance Exams</h5>
                    <a href="{{ route('admin.entrances.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle"></i> Add New Entrance Exam
                    </a>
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
                                    <th>S.N</th>
                                    <th>Title</th>
                                    <th>Slug</th>
                                    <th>Faculty</th>
                                    <th>Exam Date</th>
                                    <th>Application Deadline</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($entrances as $key => $entrance)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ Str::limit($entrance->title, 40) }}</td>
                                    <td><code>{{ Str::limit($entrance->slug, 25) }}</code></td>
                                    <td>{{ $entrance->faculty ? $entrance->faculty->name : 'General' }}</td>
                                    <td>
                                        {{ $entrance->exam_date->format('M d, Y') }}
                                        @if($entrance->is_exam_past)
                                            <span class="badge bg-danger ms-1">Past</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $entrance->application_deadline->format('M d, Y') }}
                                        @if($entrance->is_deadline_past)
                                            <span class="badge bg-danger ms-1">Closed</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($entrance->status == 1)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-warning">Draft</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.entrances.show', $entrance) }}" class="btn btn-info btn-sm">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.entrances.edit', $entrance) }}" class="btn btn-primary btn-sm">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.entrances.destroy', $entrance) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this entrance exam?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>                               
                                 </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center">No entrance exams found</td>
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
@endsection