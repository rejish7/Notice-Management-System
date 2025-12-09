@extends('backends.layouts.app')

@section('title', 'Select Faculty')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0">Select Faculty to View Syllabus</h5>
                    <a href="{{ route('admin.syllabus.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Back to All Syllabus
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

                    <form action="{{ route('admin.syllabus.select-faculty') }}" method="GET" id="faculty-select-form">
                        <div class="row mb-4">
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="faculty_id" class="form-label">Faculty <span class="text-danger">*</span></label>
                                    <select class="form-select @error('faculty_id') is-invalid @enderror" name="faculty_id" id="faculty_id" required>
                                        <option value="">Select Faculty</option>
                                        @foreach($faculties as $faculty)
                                            <option value="{{ $faculty->slug }}" {{ request('faculty_id') == $faculty->slug ? 'selected' : '' }}>
                                                {{ $faculty->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('faculty_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-7 d-flex align-items-end">
                                <div>
                                    <button type="submit" class="btn btn-primary me-2">
                                        <i class="bi bi-search"></i> View Syllabus
                                    </button>
                                    @if(request('faculty_id'))
                                        <a href="{{ route('admin.syllabus.create', ['faculty_id' => request('faculty_id')]) }}" class="btn btn-success">
                                            <i class="bi bi-plus-circle"></i> Create Syllabus for this Faculty
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>

                    @if(isset($syllabus) && count($syllabus) > 0)
                        <div class="card mt-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="m-0">Syllabi for Selected Faculty</h5>
                                <a href="{{ route('admin.syllabus.create', ['faculty_id' => request('faculty_id')]) }}" class="btn btn-success btn-sm">
                                    <i class="bi bi-plus-circle"></i> Create New Syllabus
                                </a>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th>S.N</th>
                                                <th>Subject</th>
                                                <th>Semester</th>
                                                <th>Academic Year</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($syllabus as $key => $item)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>{{ $item->subject->subject_name ?? 'N/A' }}</td>
                                                    <td>{{ $item->semester }}</td>
                                                    <td>{{ $item->academic_year }}</td>
                                                    <td>
                                                        @if($item->is_active)
                                                            <span class="badge bg-success">Active</span>
                                                        @else
                                                            <span class="badge bg-danger">Inactive</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('admin.syllabus.show', $item->slug) }}" class="btn btn-info btn-sm">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <a href="{{ route('admin.syllabus.edit', $item->slug) }}" class="btn btn-primary btn-sm">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <form action="{{ route('admin.syllabus.destroy', $item->slug) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this syllabus?')">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @elseif(request('faculty_id'))
                        <div class="alert alert-info mt-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>No syllabus found for the selected faculty.</span>
                                <a href="{{ route('admin.syllabus.create', ['faculty_id' => request('faculty_id')]) }}" class="btn btn-success btn-sm">
                                    <i class="bi bi-plus-circle"></i> Create First Syllabus
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('faculty_id').addEventListener('change', function() {
            if (this.value) {
                document.getElementById('faculty-select-form').submit();
            }
        });
    });
</script>
@endsection