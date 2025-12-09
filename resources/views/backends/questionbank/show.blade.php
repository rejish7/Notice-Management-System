@extends('backends.layouts.app')
@section('title', $questionBank->title)

@section('content')
<div class="container-fluid px-4">
    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-book me-1"></i>
                    Question Paper Details
                </div>
                <div>
                    <a href="{{ route('admin.question-bank.edit', $questionBank) }}" class="btn btn-primary btn-sm me-2">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    <a href="{{ route('admin.question-bank.index') }}" class="btn btn-secondary btn-sm">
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
                    <h2 class="fw-bold mb-3">{{ $questionBank->title }}</h2>
                    
                    <div class="d-flex align-items-center mb-3">
                        
                        <span class="badge bg-{{ $questionBank->status ? 'success' : 'warning' }} me-2">
                            {{ $questionBank->status ? 'Active' : 'Draft' }}
                        </span>
                        <span class="text-muted">
                            <i class="fas fa-university me-1"></i> {{ $questionBank->university }}
                        </span>
                    </div>
                    
                    @if($questionBank->description)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-1"></i> Description
                            </h5>
                        </div>
                        <div class="card-body">
                            {!! $questionBank->description !!}
                        </div>
                    </div>
                    @endif
                    
                    @if($questionBank->document)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-file me-1"></i> Question Paper Document
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center">
                                @if($questionBank->document_type == 'image')
                                    <img src="{{ $questionbank->document_url }}" alt="{{ $questionbank->title }}" class="img-fluid mb-3" style="max-height: 600px;">
                                @elseif($questionBank->document_type == 'pdf')
                                    <div class="ratio ratio-16x9 mb-3" style="height: 600px;">
                                        <iframe src="{{ $questionbank->document_url }}" allowfullscreen></iframe>
                                    </div>
                                @endif
                                
                                <a href="{{ $questionBank->document_url }}" target="_blank" class="btn btn-primary">
                                    <i class="bi bi-download me-1"></i> Download Question Paper
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    @if(count($relatedQuestions) > 0)
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-link me-1"></i> Related Question Papers
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group">
                                @foreach($relatedQuestions as $related)
                                <a href="{{ route('admin.question-bank.show', $related) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">{{ $related->title }}</h6>
                                        <small class="text-muted">{{ $related->subject ? $related->subject->subject_name : 'N/A' }} | {{ $related->exam_year }}</small>
                                    </div>
                                    <span class="badge bg-primary rounded-pill">
                                        {{ $related->exam_type }}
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
                                <i class="fas fa-info-circle me-1"></i> Paper Information
                            </h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Exam Type:</strong>
                                    <span>{{ $questionBank->exam_type }}</span>
                                </li>
                                
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Exam Year:</strong>
                                    <span>{{ $questionBank->exam_year }}</span>
                                </li>
                                
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Semester:</strong>
                                    <span>{{ $questionBank->semester }}</span>
                                </li>
                                
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Faculty:</strong>
                                    <span>{{ $questionBank->faculty ? $questionBank->faculty->name : 'N/A' }}</span>
                                </li>
                                
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Subject:</strong>
                                    <span>{{ $questionBank->subject ? $questionBank->subject->subject_name : 'N/A' }}</span>
                                </li>
                                
                                @if($questionBank->subject && $questionBank->subject->subject_code)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Subject Code:</strong>
                                    <span>{{ $questionBank->subject->subject_code }}</span>
                                </li>
                                @endif
                                
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Created:</strong>
                                    <span>{{ $questionBank->created_at->format('M d, Y') }}</span>
                                </li>
                                
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <strong>Last Updated:</strong>
                                    <span>{{ $questionBank->updated_at->format('M d, Y H:i') }}</span>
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
                            <p>Once you delete this question paper, there is no going back. Please be certain.</p>
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                <i class="fas fa-trash me-1"></i> Delete Question Paper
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
                Are you sure you want to delete this question paper: <strong>{{ $questionBank->title }}</strong>?
                <p class="text-danger mt-2"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('admin.question-bank.destroy', $questionBank) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Permanently</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 