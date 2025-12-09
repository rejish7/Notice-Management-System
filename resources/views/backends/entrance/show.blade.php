@extends('backends.layouts.app')

@section('title', $entrance->title)

@section('content')
<div class="container-fluid px-4">
    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-clipboard-list me-1"></i>
                    Entrance Exam Details
                </div>
                <div>
                    <a href="{{ route('admin.entrances.edit', $entrance) }}" class="btn btn-primary btn-sm me-2">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    <a href="{{ route('admin.entrances.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back to List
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
            
            <div class="row">
                <div class="col-lg-8">
                    <h2 class="fw-bold mb-3">{{ $entrance->title }}</h2>
                    
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-{{ $entrance->status ? 'success' : 'warning' }} me-2">
                            {{ $entrance->status ? 'Active' : 'Draft' }}
                        </span>
                        <span class="text-muted">
                            <i class="fas fa-university me-1"></i> {{ $entrance->institution }}
                        </span>
                    </div>
                    
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-1"></i> Description
                            </h5>
                        </div>
                        <div class="card-body">
                            {!! $entrance->description !!}
                        </div>
                    </div>
                    
                    @if($entrance->eligibility)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-check-circle me-1"></i> Eligibility Criteria
                            </h5>
                        </div>
                        <div class="card-body">
                            {!! $entrance->eligibility !!}
                        </div>
                    </div>
                    @endif
                    
                    @if($entrance->syllabus)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-book me-1"></i> Exam Syllabus
                            </h5>
                        </div>
                        <div class="card-body">
                            {!! $entrance->syllabus !!}
                        </div>
                    </div>
                    @endif
                    
                    @if($entrance->exam_centers)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-map-marker-alt me-1"></i> Exam Centers
                            </h5>
                        </div>
                        <div class="card-body">
                            {!! nl2br(e($entrance->exam_centers)) !!}
                        </div>
                    </div>
                    @endif
                    
                    @if(count($relatedEntrances) > 0)
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-link me-1"></i> Related Entrance Exams
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group">
                                @foreach($relatedEntrances as $related)
                                <a href="{{ route('admin.entrance.show', $related) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">{{ $related->title }}</h6>
                                        <small class="text-muted">{{ $related->institution }}</small>
                                    </div>
                                    <span class="badge bg-{{ $related->is_exam_past ? 'danger' : 'success' }} rounded-pill">
                                        {{ $related->is_exam_past ? 'Past' : 'Upcoming' }}
                                    </span>
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                
                <div class="col-lg-4">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-1"></i> Exam Information
                            </h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                @if($entrance->faculty)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Faculty:</strong>
                                    <span>{{ $entrance->faculty->name }}</span>
                                </li>
                                @endif
                                
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Exam Date:</strong>
                                    <span class="{{ $entrance->is_exam_past ? 'text-danger' : 'text-success' }} fw-bold">
                                        {{ $entrance->exam_date->format('M d, Y') }}
                                        @if($entrance->is_exam_past)
                                            <span class="badge bg-danger ms-1">Past</span>
                                        @endif
                                    </span>
                                </li>
                                
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Application Deadline:</strong>
                                    <span class="{{ $entrance->is_deadline_past ? 'text-danger' : 'text-success' }} fw-bold">
                                        {{ $entrance->application_deadline->format('M d, Y') }}
                                        @if($entrance->is_deadline_past)
                                            <span class="badge bg-danger ms-1">Closed</span>
                                        @endif
                                    </span>
                                </li>
                                
                                @if($entrance->exam_fee)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Exam Fee:</strong>
                                    <span>{{ $entrance->exam_fee }}</span>
                                </li>
                                @endif
                                
                                @if($entrance->website)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Website:</strong>
                                    <a href="{{ $entrance->website }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-external-link-alt me-1"></i> Visit Site
                                    </a>
                                </li>
                                @endif
                                
                                @if($entrance->attachment)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Attachment:</strong>
                                    <a href="{{ $entrance->attachment_url }}" target="_blank" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-file-download me-1"></i> Download
                                    </a>
                                </li>
                                @endif
                                
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Created:</strong>
                                    <span>{{ $entrance->created_at->format('M d, Y') }}</span>
                                </li>
                                
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Last Updated:</strong>
                                    <span>{{ $entrance->updated_at->format('M d, Y H:i') }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header bg-danger text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-trash me-1"></i> Danger Zone
                            </h5>
                        </div>
                        <div class="card-body">
                            <p>Once you delete this entrance exam, there is no going back. Please be certain.</p>
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                <i class="fas fa-trash me-1"></i> Delete Entrance Exam
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this entrance exam: <strong>{{ $entrance->title }}</strong>?
                <p class="text-danger mt-2"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('admin.entrances.destroy', $entrance) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Permanently</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 