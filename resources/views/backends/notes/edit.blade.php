@extends('backends.layouts.app')

@section('title', 'Edit Note')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0">Edit Note</h5>
                    <div>
                        <a href="{{ route('admin.notes.show', $note) }}" class="btn btn-info btn-sm me-2">
                            <i class="bi bi-eye"></i> View
                        </a>
                        <a href="{{ route('admin.notes.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Back to Notes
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

                    <form action="{{ route('admin.notes.update', $note) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Note Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $note->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="slug" class="form-label">Slug</label>
                                    <input type="text" class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $note->slug) }}" placeholder="auto-generated-if-left-empty">
                                    <small class="text-muted">Leave empty to auto-generate based on title</small>
                                    @error('slug')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                                    <textarea class="ckeditor form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $note->description) }}</textarea>
                                    @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="content" class="form-label">Content</label>
                                    <textarea class="ckeditor form-control @error('content') is-invalid @enderror" id="content" name="content" rows="10">{{ old('content', $note->content) }}</textarea>
                                    @error('content')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="faculty_id" class="form-label">Faculty <span class="text-danger">*</span></label>
                                    <select class="form-select @error('faculty_id') is-invalid @enderror" id="faculty_id" name="faculty_id" required>
                                        <option value="">Select Faculty</option>
                                        @foreach($faculties as $faculty)
                                        <option value="{{ $faculty->id }}" {{ old('faculty_id', $note->faculty_id) == $faculty->id ? 'selected' : '' }}>{{ $faculty->name }}</option>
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
                                        @foreach($subjects as $subject)
                                        <option value="{{ $subject->id }}" {{ old('subject_id', $note->subject_id) == $subject->id ? 'selected' : '' }}>{{ $subject->subject_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('subject_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="author" class="form-label">Author</label>
                                    <input type="text" class="form-control @error('author') is-invalid @enderror" id="author" name="author" value="{{ old('author', $note->author) }}">
                                    @error('author')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>

                                    <select class="form-select @error('semester') is-invalid @enderror" id="semester" name="semester" required>
                                        <option value="">Select Semester</option>
                                        <option value="1" {{ old('semester', $note->semester) == '1' ? 'selected' : '' }}>First Semester</option>
                                        <option value="2" {{ old('semester', $note->semester) == '2' ? 'selected' : '' }}>Second Semester</option>
                                        <option value="3" {{ old('semester', $note->semester) == '3' ? 'selected' : '' }}>Third Semester</option>
                                        <option value="4" {{ old('semester', $note->semester) == '4' ? 'selected' : '' }}>Fourth Semester</option>
                                        <option value="5" {{ old('semester', $note->semester) == '5' ? 'selected' : '' }}>Fifth Semester</option>
                                        <option value="6" {{ old('semester', $note->semester) == '6' ? 'selected' : '' }}>Sixth Semester</option>
                                        <option value="7" {{ old('semester', $note->semester) == '7' ? 'selected' : '' }}>Seventh Semester</option>
                                        <option value="8" {{ old('semester', $note->semester) == '8' ? 'selected' : '' }}>Eighth Semester</option>
                                    </select>
                                    @error('semester')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                </div>
                                <div class="mb-3">
                                    <label for="year" class="form-label">Year <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('year') is-invalid @enderror" id="year" name="year" value="{{ old('year', $note->year) }}" required>
                                    @error('year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="document" class="form-label">Document</label>
                                    <input type="file" class="form-control @error('document') is-invalid @enderror" id="document" name="document" accept=".pdf,.doc,.docx,.ppt,.pptx">
                                    <small class="text-muted">Allowed formats: PDF, DOC, DOCX, PPT, PPTX (Max: 10MB)</small>
                                    @error('document')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    
                                    @if($note->document)
                                        <div class="mt-2">
                                            <p class="mb-1">Current document:
                                                <a href="{{ $note->document_url }}" target="_blank" class="text-decoration-none">
                                                    <i class="fas fa-file me-1"></i> View Document
                                                </a>
                                            </p>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="remove_document" name="remove_document" value="1">
                                                <label class="form-check-label text-danger" for="remove_document">
                                                    Remove current document
                                                </label>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                                        <option value="1" {{ old('status', $note->status) == '1' ? 'selected' : '' }}>Published</option>
                                        <option value="0" {{ old('status', $note->status) == '0' ? 'selected' : '' }}>Draft</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="text-end mt-3">
                                <button type="submit" class="btn btn-primary">Update Note</button>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection