@extends('backends.layouts.app')
@section('title', 'Add New Question Paper')

@section('content')
<div class="container-fluid px-4">
    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-book me-1"></i>
                    Add New Question Paper
                </div>
                <a href="{{ route('admin.question-bank.index') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Back to List
                </a>
            </div>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> Please check the form below for errors.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('admin.question-bank.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="title" class="form-label">Paper Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="slug" class="form-label">Slug</label>
                            <input type="text" class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug') }}" placeholder="auto-generated-if-left-empty">
                            <small class="text-muted">Leave empty to auto-generate based on paper title</small>
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="university" class="form-label">University/Institution <span class="text-danger">*</span></label>
                            <input type="hidden" name="university" value="TU">
                            <p class="form-control-plaintext">TU (Tribhuvan University)</p>
                            @error('university')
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
                                    <option value="{{ $faculty->id }}" {{ old('faculty_id') == $faculty->id ? 'selected' : '' }}>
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
                            <label for="subject_id" class="form-label">Subject <span class="text-danger">*</span></label>
                            <select class="form-select @error('subject_id') is-invalid @enderror" id="subject_id" name="subject_id" required>
                                <option value="">Select Subject</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                        {{ $subject->subject_name }} - {{ $subject->subject_code }}
                                    </option>
                                @endforeach
                            </select>
                            @error('subject_id')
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
                                <option value="Midterm" {{ old('exam_type') == 'Midterm' ? 'selected' : '' }}>Midterm</option>
                                <option value="Final" {{ old('exam_type') == 'Final' ? 'selected' : '' }}>Final</option>
                                <option value="Quiz" {{ old('exam_type') == 'Quiz' ? 'selected' : '' }}>Quiz</option>
                                <option value="Supplementary" {{ old('exam_type') == 'Supplementary' ? 'selected' : '' }}>Supplementary</option>
                                <option value="Entrance" {{ old('exam_type') == 'Entrance' ? 'selected' : '' }}>Entrance</option>
                                <option value="Other" {{ old('exam_type') == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('exam_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="exam_year" class="form-label">Exam Year <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('exam_year') is-invalid @enderror" id="exam_year" name="exam_year" value="{{ old('exam_year') }}" placeholder="e.g. 2023" required min="1900" max="2100">
                            @error('exam_year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
                            <select class="form-select @error('semester') is-invalid @enderror" id="semester" name="semester" required>
                            <option value="">Select Semester</option>
                                        <option value="1" {{ old('semester') == '1' ? 'selected' : '' }}>1st Semester</option>
                                        <option value="2" {{ old('semester') == '2' ? 'selected' : '' }}>2nd Semester</option>
                                        <option value="3" {{ old('semester') == '3' ? 'selected' : '' }}>3rd Semester</option>
                                        <option value="4" {{ old('semester') == '4' ? 'selected' : '' }}>4th Semester</option>
                                        <option value="5" {{ old('semester') == '5' ? 'selected' : '' }}>5th Semester</option>
                                        <option value="6" {{ old('semester') == '6' ? 'selected' : '' }}>6th Semester</option>
                                        <option value="7" {{ old('semester') == '7' ? 'selected' : '' }}>7th Semester</option>
                                        <option value="8" {{ old('semester') == '8' ? 'selected' : '' }}>8th Semester</option>
                            </select>
                            @error('semester')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="document" class="form-label">Question Paper Document </label>
                            <input type="file" class="form-control @error('document') is-invalid @enderror" id="document" name="document" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            <small class="text-muted">Allowed formats: PDF, DOC, DOCX, JPG, JPEG, PNG (Max: 10MB)</small>
                            @error('document')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="ckeditor form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row mb-3">
                   
                    <div class="col-md-6">
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input @error('status') is-invalid @enderror" type="checkbox" id="status" name="status" value="1" {{ old('status', 1) ? 'checked' : '' }}>
                                <label class="form-check-label" for="status">Active</label>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary">Save Question Paper</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Initialize rich text editor for description
        if (typeof ClassicEditor !== 'undefined') {
            ClassicEditor
                .create(document.querySelector('#description'))
                .catch(error => {
                    console.error(error);
                });
        }
        
        // Dynamic subject loading based on faculty selection
        $('#faculty_id').change(function() {
            var facultyId = $(this).val();
            if (facultyId) {
                $.ajax({
                    url: '/admin/get-subjects/' + facultyId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#subject_id').empty();
                        $('#subject_id').append('<option value="">Select Subject</option>');
                        $.each(data, function(key, value) {
                            $('#subject_id').append('<option value="' + value.id + '">' + value.subject_name + ' - ' + value.subject_code + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading subjects:', error);
                    }
                });
            } else {
                $('#subject_id').empty();
                $('#subject_id').append('<option value="">Select Subject</option>');
            }
        });
    });
</script>
@endsection