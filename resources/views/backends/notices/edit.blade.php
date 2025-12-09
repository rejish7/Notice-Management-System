@extends('backends.layouts.app')

@section('title', 'Edit Notice')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0">Edit Notice</h5>
                    <div>
                        <a href="{{ route('admin.notices.show', $notice) }}" class="btn btn-info btn-sm me-2">
                            <i class="bi bi-eye"></i> View
                        </a>
                        <a href="{{ route('admin.notices.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Back to Notices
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

                    <form action="{{ route('admin.notices.update', $notice) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Notice Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $notice->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="slug" class="form-label">Slug</label>
                                    <input type="text" class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $notice->slug) }}" placeholder="auto-generated-if-left-empty">
                                    <small class="text-muted">Leave empty to auto-generate based on title</small>
                                    @error('slug')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="content" class="form-label">Content <span class="text-danger">*</span></label>
                                    <textarea class="ckeditor form-control @error('content') is-invalid @enderror" id="content" name="content" rows="10">{{ old('content', $notice->content) }}</textarea>
                                    @error('content')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                                    <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                        <option value="">Select Type</option>
                                        <option value="general" {{ old('type') == 'general' ? 'selected' : '' }}>General</option>
                                        <option value="important" {{ old('type') == 'important' ? 'selected' : '' }}>Important</option>
                                        <option value="featured" {{ old('type') == 'featured' ? 'selected' : '' }}>Featured</option>
                                        <option value="academic" {{ old('type') == 'academic' ? 'selected' : '' }}>Academic</option>
                                        <option value="exam" {{ old('type') == 'exam' ? 'selected' : '' }}>Exam</option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="faculty_id" class="form-label">Faculty</label>
                                    <select class="form-select @error('faculty_id') is-invalid @enderror" id="faculty_id" name="faculty_id">
                                        <option value="">All Faculties</option>
                                        @foreach($faculties as $faculty)
                                            <option value="{{ $faculty->id }}" {{ old('faculty_id', $notice->faculty_id) == $faculty->id ? 'selected' : '' }}>{{ $faculty->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('faculty_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="notice_date" class="form-label">Notice Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('notice_date') is-invalid @enderror" id="notice_date" name="notice_date" value="{{ old('notice_date', $notice->notice_date->format('Y-m-d')) }}" required>
                                    @error('notice_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="expiry_date" class="form-label">Expiry Date</label>
                                    <input type="date" class="form-control @error('expiry_date') is-invalid @enderror" id="expiry_date" name="expiry_date" value="{{ old('expiry_date', $notice->expiry_date ? $notice->expiry_date->format('Y-m-d') : '') }}">
                                    <small class="form-text text-muted">Leave empty if notice doesn't expire</small>
                                    @error('expiry_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="card mb-3">
                            <div class="card-header">
                                <h5 class="mb-0">Attachment</h5>
                            </div>
                            <div class="card-body">
                                @if($notice->attachment)
                                    <div class="mb-3">
                                        <div class="d-flex align-items-center">
                                            <a href="{{ Storage::url($notice->attachment) }}" target="_blank" 
                                                class="btn btn-sm btn-outline-primary me-2">
                                                <i class="fas fa-file me-1"></i> View Current File
                                            </a>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" 
                                                    name="remove_attachment" id="remove_attachment" value="1">
                                                <label class="form-check-label" for="remove_attachment">
                                                    Remove attachment
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="mb-3">
                                    <label for="attachment" class="form-label">
                                        {{ $notice->attachment ? 'Replace' : 'Upload' }} Attachment
                                    </label>
                                    <input type="file" class="form-control @error('attachment') is-invalid @enderror" 
                                        id="attachment" name="attachment" accept=".pdf,.doc,.docx">
                                    <div class="form-text">Allowed formats: PDF, DOC, DOCX (Max: 10MB)</div>
                                    @error('attachment')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                                
                               
                                
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                                        <option value="1" {{ old('status', $notice->status) == '1' ? 'selected' : '' }}>Published</option>
                                        <option value="0" {{ old('status', $notice->status) == '0' ? 'selected' : '' }}>Draft</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="text-end mt-3">
                            <button type="reset" class="btn btn-secondary">Reset</button>
                            <button type="submit" class="btn btn-primary">Update Notice</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    #content {
        min-height: 300px;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add rich text editor to content field if available
        if (typeof ClassicEditor !== 'undefined' && document.querySelector('#content')) {
            ClassicEditor
                .create(document.querySelector('#content'))
                .catch(error => {
                    console.error(error);
                });
        }
    });
</script>
@endpush