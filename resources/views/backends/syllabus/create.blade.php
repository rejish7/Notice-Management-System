@extends('backends.layouts.app')

@section('title', 'Add New Syllabus')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0">
                        @if(isset($defaultFaculty))
                            Add New Syllabus for {{ $defaultFaculty->name }}
                        @else
                            Add New Syllabus
                        @endif
                    </h5>
                    <div>
                        @if(request()->has('faculty_id'))
                            <a href="{{ route('admin.syllabus.select-faculty', ['faculty_id' => request('faculty_id')]) }}" class="btn btn-secondary btn-sm me-2">
                                <i class="bi bi-arrow-left"></i> Back to Faculty
                            </a>
                        @endif
                        <a href="{{ route('admin.syllabus.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Back to All Syllabi
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.syllabus.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">

                            <!-- Left Section -->
                            <div class="col-md-6">

                                <!-- Faculty -->
                                <div class="mb-3">
                                    <label for="faculty_id" class="form-label">Faculty <span class="text-danger">*</span></label>
                                    @if(isset($defaultFaculty))
                                        <input type="hidden" name="faculty_id" id="faculty_id" value="{{ $defaultFaculty->id }}">
                                        <p class="form-control-plaintext">{{ $defaultFaculty->name }}</p>
                                    @else
                                        <select class="form-select @error('faculty_id') is-invalid @enderror" name="faculty_id" id="faculty_id" required>
                                            <option value="">Select Faculty</option>
                                            @foreach($faculties as $faculty)
                                                <option value="{{ $faculty->id }}" data-slug="{{ $faculty->slug }}" {{ old('faculty_id') == $faculty->id ? 'selected' : '' }}>
                                                    {{ $faculty->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @endif
                                    @error('faculty_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Subject -->
                                <div class="mb-3">
                                    <label for="subject_id" class="form-label">Subject <span class="text-danger">*</span></label>
                                    <select class="form-select @error('subject_id') is-invalid @enderror" name="subject_id" id="subject_id" required>
                                        <option value="">Select Subject</option>
                                        @if(isset($subjects) && count($subjects) > 0)
                                            @foreach($subjects as $subject)
                                                <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                                    {{ $subject->subject_name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    @error('subject_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Slug -->
                                <div class="mb-3">
                                    <label for="slug" class="form-label">Slug</label>
                                    <input type="text" class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug') }}" placeholder="Auto-generated if left empty">
                                    <small class="text-muted">Leave empty to auto-generate from subject, semester and academic year.</small>
                                    @error('slug')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <!-- Right Section -->
                            <div class="col-md-6">

                                <!-- University Name -->
                                <div class="mb-3">
                                    <label class="form-label">University/Institution <span class="text-danger">*</span></label>
                                    <input type="hidden" name="university_name" value="TU">
                                    <p class="form-control-plaintext">TU (Tribhuvan University)</p>
                                    @error('university_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Semester -->
                                <div class="mb-3">
                                    <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
                                    <select class="form-select @error('semester') is-invalid @enderror" id="semester" name="semester" required>
                                        <option value="">Select Semester</option>
                                        @for($i = 1; $i <= 8; $i++)
                                            <option value="{{ $i }}" {{ old('semester') == $i ? 'selected' : '' }}>
                                                {{ $i }}{{ $i == 1 ? 'st' : ($i == 2 ? 'nd' : ($i == 3 ? 'rd' : 'th')) }} Semester
                                            </option>
                                        @endfor
                                    </select>
                                    @error('semester')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Academic Year -->
                                <div class="mb-3">
                                    <label for="academic_year" class="form-label">Academic Year <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('academic_year') is-invalid @enderror" id="academic_year" name="academic_year" value="{{ old('academic_year') }}" placeholder="e.g., 2023-2024" required>
                                    @error('academic_year')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <div class="col-md-12">

                                <!-- Description -->
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                                    <textarea class="ckeditor form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- File Upload -->
                                <div class="mb-3">
                                    <label for="file" class="form-label">Syllabus Document (PDF) <small class="text-muted">Max 5MB</small></label>
                                    <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" accept=".pdf">
                                    @error('file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Status -->
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input @error('is_active') is-invalid @enderror" id="is_active" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Active Status</label>
                                    @error('is_active')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary mt-3">Create Syllabus</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@if(isset($groupedSyllabi) && count($groupedSyllabi) > 0)
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h5 class="m-0">Existing Syllabi for {{ $defaultFaculty->name ?? 'Selected Faculty' }}</h5>
        </div>
        <div class="card-body">
            @foreach($groupedSyllabi as $semester => $syllabusItems)
                <div class="mb-4">
                    <h6 class="border-bottom pb-2">Semester {{ $semester }}</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Subject</th>
                                    <th>Academic Year</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($syllabusItems as $item)
                                    <tr>
                                        <td>{{ $item->subject->subject_name ?? 'N/A' }}</td>
                                        <td>{{ $item->academic_year }}</td>
                                        <td>
                                            @if($item->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.syllabus.show', $item->slug) }}" class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.syllabus.edit', $item->slug) }}" class="btn btn-sm btn-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function() {
    const facultySelect = document.getElementById('faculty_id');
    const subjectSelect = document.getElementById('subject_id');
    
    // Function to load subjects and syllabus options when faculty changes
    facultySelect.addEventListener('change', function() {
        const facultyId = this.value;
        if (!facultyId) {
            // Clear dropdowns if no faculty selected
            subjectSelect.innerHTML = '<option value="">Select Subject</option>';
            if (typeof syllabusSelect !== 'undefined') {
                syllabusSelect.innerHTML = '<option value="">Select syllabus</option>';
            }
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
@endsection
