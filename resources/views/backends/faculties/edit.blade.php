@extends('backends.layouts.app')

@section('title', 'Edit Faculty')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0">Edit Faculty: {{ $faculty->name }}</h5>
                    <div>
                        <a href="{{ route('admin.faculties.show', $faculty) }}" class="btn btn-info btn-sm me-2">
                            <i class="bi bi-eye"></i> View
                        </a>
                        <a href="{{ route('admin.faculties.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Back to Faculties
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

                    <form action="{{ route('admin.faculties.update', $faculty) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Faculty Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $faculty->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="slug" class="form-label">Slug <small class="text-muted" id="slugFeedback"><i class="bi bi-arrow-up-left"></i> Auto-generated from name</small></label>
                                    <div class="input-group">
                                        <input type="text" class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $faculty->slug) }}" placeholder="auto-generated-as-you-type">
                                        <button class="btn btn-outline-secondary" type="button" id="regenerateSlug" title="Regenerate slug from name">
                                            <i class="bi bi-arrow-repeat"></i>
                                        </button>
                                    </div>
                                    @error('slug')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                                        <option value="1" {{ old('status', $faculty->status) == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status', $faculty->status) == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class=" ckeditor form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $faculty->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="text-end mt-3">
                            <button type="submit" class="btn btn-primary">Update Faculty</button>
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
        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');
        const regenerateBtn = document.getElementById('regenerateSlug');
        const slugFeedback = document.getElementById('slugFeedback');
        
        // Function to convert name to slug
        function generateSlug(text) {
            return text
                .toString()
                .toLowerCase()
                .trim()
                .replace(/\s+/g, '-')        // Replace spaces with -
                .replace(/[^\w\-]+/g, '')    // Remove all non-word characters
                .replace(/\-\-+/g, '-')      // Replace multiple - with single -
                .replace(/^-+/, '')          // Trim - from start of text
                .replace(/-+$/, '');         // Trim - from end of text
        }
        
        // Flag to track if slug has been manually changed
        // For edit form, assume the slug is manually set if it doesn't match the auto-generated one
        let slugManuallyModified = slugInput.value !== generateSlug(nameInput.value);
        
        if (slugManuallyModified) {
            slugFeedback.innerHTML = '<i class="bi bi-pencil-square text-info"></i> Manually edited';
        }
        
        // Generate slug when name input changes in real-time
        nameInput.addEventListener('input', function() {
            // Only auto-update if the slug hasn't been manually changed
            if (!slugManuallyModified) {
                slugInput.value = generateSlug(nameInput.value);
                // Add visual feedback
                slugFeedback.innerHTML = '<i class="bi bi-arrow-up-left text-success"></i> Auto-generated from name';
                setTimeout(() => {
                    slugFeedback.innerHTML = '<i class="bi bi-arrow-up-left"></i> Auto-generated from name';
                }, 1000);
            }
        });
        
        // Track manual changes to slug
        slugInput.addEventListener('input', function() {
            slugManuallyModified = true;
            slugFeedback.innerHTML = '<i class="bi bi-pencil-square text-info"></i> Manually edited';
        });
        
        // Regenerate slug when button is clicked
        regenerateBtn.addEventListener('click', function() {
            if (nameInput.value) {
                slugInput.value = generateSlug(nameInput.value);
                slugManuallyModified = false;
                slugFeedback.innerHTML = '<i class="bi bi-arrow-clockwise text-success"></i> Regenerated from name';
                setTimeout(() => {
                    slugFeedback.innerHTML = '<i class="bi bi-arrow-up-left"></i> Auto-generated from name';
                }, 1000);
            }
        });
    });
</script>
@endpush