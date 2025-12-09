@extends('backends.layouts.app')
@section('title', 'Edit Entrance Exam')

@section('content')
<div class="container-fluid px-4">
    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-clipboard-list me-1"></i>
                    Edit Entrance Exam
                </div>
                <div>
                    <a href="{{ route('admin.entrances.show', $entrance) }}" class="btn btn-info btn-sm me-2">
                        <i class="fas fa-eye me-1"></i> View
                    </a>
                    <a href="{{ route('admin.entrances.index') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back to List
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> Please check the form below for errors.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('admin.entrances.update', $entrance) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="title" class="form-label">Exam Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $entrance->title) }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="slug" class="form-label">Slug</label>
                            <input type="text" class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $entrance->slug) }}" placeholder="auto-generated-if-left-empty">
                            <small class="text-muted">Leave empty to auto-generate based on exam title</small>
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Institution Name</label>
                            <input type="hidden" name="institution" value="TU">
                            <p class="form-control-plaintext">TU (Tribhuvan University)</p>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="faculty_id" class="form-label">Faculty</label>
                            <select class="form-select @error('faculty_id') is-invalid @enderror" id="faculty_id" name="faculty_id">
                                <option value="">Select Faculties</option>
                                @foreach($faculties as $faculty)
                                    <option value="{{ $faculty->id }}" {{ old('faculty_id', $entrance->faculty_id) == $faculty->id ? 'selected' : '' }}>
                                        {{ $faculty->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('faculty_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="exam_date" class="form-label">Exam Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('exam_date') is-invalid @enderror" id="exam_date" name="exam_date" value="{{ old('exam_date', $entrance->exam_date->format('Y-m-d')) }}" required>
                            @error('exam_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="application_deadline" class="form-label">Application Deadline <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('application_deadline') is-invalid @enderror" id="application_deadline" name="application_deadline" value="{{ old('application_deadline', $entrance->application_deadline->format('Y-m-d')) }}" required>
                            @error('application_deadline')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="exam_fee" class="form-label">Exam Fee</label>
                            <input type="text" class="form-control @error('exam_fee') is-invalid @enderror" id="exam_fee" name="exam_fee" value="{{ old('exam_fee', $entrance->exam_fee) }}">
                            @error('exam_fee')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="website" class="form-label">Application Website</label>
                            <input type="url" class="form-control @error('website') is-invalid @enderror" id="website" name="website" value="{{ old('website', $entrance->website) }}" placeholder="https://example.com">
                            @error('website')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="attachment" class="form-label">Attachment (Brochure/Form)</label>
                            <input type="file" class="form-control @error('attachment') is-invalid @enderror" id="attachment" name="attachment">
                            <small class="text-muted">Max file size: 10MB. Allowed formats: PDF, DOC, DOCX</small>
                            @error('attachment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            
                            @if($entrance->attachment)
                                <div class="mt-2">
                                    <p class="mb-1">Current attachment: 
                                        <a href="{{ $entrance->attachment_url }}" target="_blank" class="text-decoration-none">
                                            <i class="fas fa-file me-1"></i> View Document
                                        </a>
                                    </p>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="remove_attachment" name="remove_attachment" value="1">
                                        <label class="form-check-label text-danger" for="remove_attachment">
                                            Remove current attachment
                                        </label>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

               
                <div class="mb-3">
                    <label for="exam_centers" class="form-label">Exam Centers</label>
                    <textarea class="ckeditor form-control @error('exam_centers') is-invalid @enderror" id="exam_centers" name="exam_centers" rows="2">{{ old('exam_centers', $entrance->exam_centers) }}</textarea>
                    <small class="text-muted">Enter one center per line or comma-separated list</small>
                    @error('exam_centers')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

               

                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input @error('status') is-invalid @enderror" type="checkbox" id="status" name="status" value="1" {{ old('status', $entrance->status) ? 'checked' : '' }}>
                        <label class="form-check-label" for="status">Active</label>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary">Update Entrance Exam</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

