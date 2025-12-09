@extends('backends.layouts.app')

@section('title', $admission->title)

@section('content')
<div class="container-fluid px-4">
    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-graduation-cap me-1"></i>
                    Admission Notice Details
                </div>
                <div>
                    <a href="{{ route('admin.admission.edit', $admission) }}" class="btn btn-primary btn-sm me-2">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    <a href="{{ route('admin.admission.index') }}" class="btn btn-secondary btn-sm">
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
                    <h2 class="fw-bold mb-3">{{ $admission->title }}</h2>
                    
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-{{ $admission->status ? 'success' : 'warning' }} me-2">
                            {{ $admission->status ? 'Active' : 'Draft' }}
                        </span>
                        <span class="text-muted">
                            <i class="fas fa-university me-1"></i> {{ $admission->university }}
                        </span>
                    </div>
                    
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-1"></i> Description
                            </h5>
                        </div>
                        <div class="card-body">
                            {!! $admission->description !!}
                        </div>
                    </div>
                    
                    @if($admission->eligibility)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-check-circle me-1"></i> Eligibility Criteria
                            </h5>
                        </div>
                        <div class="card-body">
                            {!! $admission->eligibility !!}
                        </div>
                    </div>
                    @endif
                    
                    @if(count($relatedAdmissions) > 0)
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-link me-1"></i> Related Admission Notices
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group">
                                @foreach($relatedAdmissions as $related)
                                <a href="{{ route('admin.admission.show', $related) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">{{ $related->title }}</h6>
                                        <small class="text-muted">{{ $related->institution }}</small>
                                    </div>
                                    <span class="badge bg-{{ $related->is_expired ? 'danger' : 'success' }} rounded-pill">
                                        {{ $related->is_expired ? 'Expired' : 'Active' }}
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
                                <i class="fas fa-info-circle me-1"></i> Admission Information
                            </h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                @if($admission->faculty)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Faculty:</strong>
                                    <span>{{ $admission->faculty->name }}</span>
                                </li>
                                @endif
                                
                                @if($admission->course)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Course/Program:</strong>
                                    <span>{{ $admission->course }}</span>
                                </li>
                                @endif
                                
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Application Period:</strong>
                                    <div class="text-end">
                                        <div>Start: {{ $admission->start_date->format('M d, Y') }}</div>
                                        @if($admission->end_date)
                                        <div>End: {{ $admission->end_date->format('M d, Y') }}</div>
                                        @endif
                                    </div>
                                </li>
                                
                                @if($admission->application_fee)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Application Fee:</strong>
                                    <span>NPR {{ number_format($admission->application_fee, 2) }}</span>
                                </li>
                                @endif

                                @if($admission->contact_email)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Email:</strong>
                                    <a href="mailto:{{ $admission->contact_email }}">{{ $admission->contact_email }}</a>
                                </li>
                                @endif

                                @if($admission->contact_phone)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Phone:</strong>
                                    <span>{{ $admission->contact_phone }}</span>
                                </li>
                                @endif
                                
                                @if($admission->website)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Website:</strong>
                                    <a href="{{ $admission->website }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-external-link-alt me-1"></i> Visit Site
                                    </a>
                                </li>
                                @endif
                                
                                @if($admission->attachment)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Attachment:</strong>
                                    <a href="{{ Storage::url($admission->attachment) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-file-download me-1"></i> Download
                                    </a>
                                </li>
                                @endif
                                
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Created:</strong>
                                    <span>{{ $admission->created_at->format('M d, Y') }}</span>
                                </li>
                                
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Last Updated:</strong>
                                    <span>{{ $admission->updated_at->format('M d, Y H:i') }}</span>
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
                            <p>Once you delete this admission notice, there is no going back. Please be certain.</p>
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                <i class="fas fa-trash me-1"></i> Delete Admission Notice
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
                Are you sure you want to delete this admission notice: <strong>{{ $admission->title }}</strong>?
                <p class="text-danger mt-2"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('admin.admission.destroy', $admission) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Permanently</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection