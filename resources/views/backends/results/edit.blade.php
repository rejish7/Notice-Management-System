@extends('backends.layouts.app')
@section('title', 'Edit Result')

@section('content')
<div class="container-fluid px-4">
    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-graduation-cap me-1"></i>
                    Edit Result
                </div>
                <div>
                    <a href="{{ route('admin.results.index') }}" class="btn btn-primary btn-sm">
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

            <form action="{{ route('admin.results.update', $result) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $result->title) }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="slug" class="form-label">Slug</label>
                    <input type="text" class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $result->slug) }}" placeholder="auto-generated-if-left-empty">
                    <small class="text-muted">Leave empty to auto-generate based on result title</small>
                    @error('slug')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="year" class="form-label">Year <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('year') is-invalid @enderror" id="year" name="year" value="{{ old('year', $result->year) }}" required maxlength="4" minlength="4" pattern="[0-9]{4}">
                            @error('year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
                            <select class="form-select @error('semester') is-invalid @enderror" id="semester" name="semester" required>
                                <option value="">Select Semester</option>
                                <option value="1" {{ old('semester', $result->semester) == '1' ? 'selected' : '' }}>1st Semester</option>
                                <option value="2" {{ old('semester', $result->semester) == '2' ? 'selected' : '' }}>2nd Semester</option>
                                <option value="3" {{ old('semester', $result->semester) == '3' ? 'selected' : '' }}>3rd Semester</option>
                                <option value="4" {{ old('semester', $result->semester) == '4' ? 'selected' : '' }}>4th Semester</option>
                                <option value="5" {{ old('semester', $result->semester) == '5' ? 'selected' : '' }}>5th Semester</option>
                                <option value="6" {{ old('semester', $result->semester) == '6' ? 'selected' : '' }}>6th Semester</option>
                                <option value="7" {{ old('semester', $result->semester) == '7' ? 'selected' : '' }}>7th Semester</option>
                                <option value="8" {{ old('semester', $result->semester) == '8' ? 'selected' : '' }}>8th Semester</option>
                            </select>
                            @error('semester')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="faculty_id" class="form-label">Faculty <span class="text-danger">*</span></label>
                            <select class="form-select @error('faculty_id') is-invalid @enderror" id="faculty_id" name="faculty_id" required>
                                <option value="">Select Faculty</option>
                                @foreach($faculties as $faculty)
                                    <option value="{{ $faculty->id }}" {{ old('faculty_id', $result->faculty_id) == $faculty->id ? 'selected' : '' }}>
                                        {{ $faculty->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('faculty_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="exam_type" class="form-label">Exam Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('exam_type') is-invalid @enderror" id="exam_type" name="exam_type" required>
                                <option value="">Select Exam Type</option>
                                <option value="Midterm" {{ old('exam_type', $result->exam_type) == 'Midterm' ? 'selected' : '' }}>Midterm</option>
                                <option value="Final" {{ old('exam_type', $result->exam_type) == 'Final' ? 'selected' : '' }}>Final</option>
                                <option value="Quiz" {{ old('exam_type', $result->exam_type) == 'Quiz' ? 'selected' : '' }}>Quiz</option>
                                <option value="Supplementary" {{ old('exam_type', $result->exam_type) == 'Supplementary' ? 'selected' : '' }}>Supplementary</option>
                                <option value="Entrance" {{ old('exam_type', $result->exam_type) == 'Entrance' ? 'selected' : '' }}>Entrance</option>
                                <option value="Other" {{ old('exam_type', $result->exam_type) == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('exam_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="result_date" class="form-label">Result Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('result_date') is-invalid @enderror" id="result_date" name="result_date" value="{{ old('result_date', $result->result_date) }}" required max="{{ date('Y-m-d') }}">
                            @error('result_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                    <div class="card mb-3">
                            <div class="card-header">
                                <h5 class="mb-0">Attachment</h5>
                            </div>
                            <div class="card-body">
                                @if($result->document)
                                    <div class="mb-3">
                                        <div class="d-flex align-items-center">
                                            <a href="{{ Storage::url($result->document) }}" target="_blank" 
                                                class="btn btn-sm btn-outline-primary me-2">
                                                <i class="fas fa-file me-1"></i> View Current File
                                            </a>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" 
                                                    name="remove_document" id="remove_document" value="1">
                                                <label class="form-check-label" for="remove_document">
                                                    Remove attachment
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="mb-3">
                                    <label for="attachment" class="form-label">
                                        {{ $result->document ? 'Replace' : 'Upload' }} Document
                                    </label>
                                    <input type="file" class="form-control @error('document') is-invalid @enderror" 
                                        id="document" name="document" accept=".pdf,.doc,.docx">
                                    <div class="form-text">Allowed formats: PDF, DOC, DOCX (Max: 10MB)</div>
                                    @error('document')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="external_url" class="form-label">External URL</label>
                            <input type="url" class="form-control @error('external_url') is-invalid @enderror" id="external_url" name="external_url" value="{{ old('external_url', $result->external_url) }}">
                            @error('external_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="ckeditor form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $result->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row mb-3">
                    
                    <div class="col-md-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input @error('status') is-invalid @enderror" type="checkbox" id="status" name="status" value="1" {{ old('status', $result->status == 'active') ? 'checked' : '' }}>
                            <label class="form-check-label" for="status">Active</label>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary">Update Result</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof ClassicEditor !== 'undefined') {
            ClassicEditor
                .create(document.querySelector('#description'))
                .catch(error => {
                    console.error(error);
                });
        }
    });
</script>
@endsection