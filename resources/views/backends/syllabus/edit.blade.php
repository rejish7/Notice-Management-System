@extends('backends.layouts.app')

@section('title', 'Edit Syllabus')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0">Edit Syllabus</h5>
                    <a href="{{ route('admin.syllabus.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Back to Syllabus
                    </a>
                </div>
                <div class="card-body">
                    @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    <form action="{{ route('admin.syllabus.update', $syllabu->slug) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">

                                <div class="mb-3">
                                    <label for="faculty_id" class="form-label">Faculty <span class="text-danger">*</span></label>
                                    <select class="form-select @error('faculty_id') is-invalid @enderror" id="faculty_id" name="faculty_id" required>
                                        <option value="">Select Faculty</option>
                                        @foreach($faculties as $faculty)
                                        <option value="{{ $faculty->id }}" data-slug="{{ $faculty->slug }}" {{ old('faculty_id', $syllabu->faculty_id) == $faculty->id ? 'selected' : '' }}>
                                            {{ $faculty->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('faculty_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="subject_id" class="form-label">Subject <span class="text-danger">*</span></label>
                                    <select class="form-select @error('subject_id') is-invalid @enderror" id="subject_id" name="subject_id" required>
                                        <option value="">Select Subject</option>
                                        @foreach($subjects as $subject )
                                        <option value="{{$subject->id}}" data-slug="{{$subject->slug}}"{{old('subject_id',$syllabu->subject_id)==$subject->id ? 'selected':''}}>
                                            {{$subject->subject_name}}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('subject_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">University Name</label>
                                    <input type="hidden" name="university_name" value="TU">
                                    <p class="form-control-plaintext">TU (Tribhuvan University)</p>
                                </div>

                                <div class="mb-3">
                                    <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
                                    <select class="form-select @error('semester') is-invalid @enderror" id="semester" name="semester" required>
                                        <option value="">Select Semester</option>
                                        @for($i = 1; $i <= 8; $i++)
                                        <option value="{{ $i }}" {{ old('semester', $syllabu->semester) == $i ? 'selected' : '' }}>
                                            {{ $i }}{{ $i == 1 ? 'st' : ($i == 2 ? 'nd' : ($i == 3 ? 'rd' : 'th')) }} Semester
                                        </option>
                                        @endfor
                                    </select>
                                    @error('semester')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="academic_year" class="form-label">Academic Year <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('academic_year') is-invalid @enderror" id="academic_year" name="academic_year" value="{{ old('academic_year', $syllabu->academic_year) }}" required>
                                    @error('academic_year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                                    <textarea class="ckeditor form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" required>{{ old('description', $syllabu->description) }}</textarea>
                                    @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input @error('is_active') is-invalid @enderror" id="is_active" name="is_active" value="1" {{ old('is_active', $syllabu->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">Active Status</label>
                                        @error('is_active')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Document Section -->
                            <div class="col-md-12">
                                <div class="card mb-3 border">
                                    <div class="card-header bg-light">
                                        <h6 class="m-0">Document</h6>
                                    </div>
                                    <div class="card-body">
                                        @if($syllabu->document)
                                        <div class="alert alert-info mb-3">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong>Current Document:</strong>
                                                    <a href="{{ Storage::url($syllabu->document) }}" target="_blank">View Document</a>
                                                </div>
                                                <div class="form-check ms-3">
                                                    <input class="form-check-input" type="checkbox" name="remove_document" id="remove_document" value="1">
                                                    <label class="form-check-label" for="remove_document">Remove Document</label>
                                                </div>
                                            </div>
                                        </div>
                                        @endif

                                        <div class="mb-3">
                                            <label for="file" class="form-label">Upload New Document (PDF) <small class="text-muted">Max 5MB</small></label>
                                            <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" accept=".pdf">
                                            @error('file')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-end mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Update Syllabus
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const facultySelect = document.getElementById('faculty_id');
    const subjectSelect = document.getElementById('subject_id');
    
    // Function to load subjects when faculty changes
    facultySelect.addEventListener('change', function() {
        const facultyId = this.value;
        if (!facultyId) {
            // Clear dropdown if no faculty selected
            subjectSelect.innerHTML = '<option value="">Select Subject</option>';
            return;
        }
        
        // Get the selected faculty option
        const selectedOption = facultySelect.options[facultySelect.selectedIndex];
        const facultySlug = selectedOption.getAttribute('data-slug') || facultyId;
        
        // Fetch subjects for selected faculty
        fetch(`/admin/syllabus/get-subjects-by-faculty/${facultySlug}`)
            .then(response => response.json())
            .then(data => {
                // Clear subject dropdown
                subjectSelect.innerHTML = '<option value="">Select Subject</option>';
                
                // Add subjects to dropdown
                data.forEach(subject => {
                    const option = document.createElement('option');
                    option.value = subject.id;
                    option.textContent = subject.subject_name;
                    subjectSelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error loading subjects:', error));
    });
    
    // Trigger change event if faculty is already selected
    if (facultySelect.value) {
        const event = new Event('change');
        facultySelect.dispatchEvent(event);
    }
});
</script>
@endpush
