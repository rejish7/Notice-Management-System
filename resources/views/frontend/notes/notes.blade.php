@extends('frontend.layouts.app')

@section('content')
<div class="notes-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h2 class="h4 mb-3">Study Notes</h2>
                        <div class="text-muted mb-4">
                            Download the latest notes for all subjects. Stay updated with course materials and learning objectives.
                        </div>
                        <!-- Notes List -->
                        <div class="notes-list">
                            @if($notes->isEmpty())
                            <div class="alert alert-danger">
                                No Notes found. Please try a different filter.
                            </div>
                            @else
                            @foreach($notes as $note)
                            <div class="card mb-3 note-card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-9">
                                            <h5 class="card-title">{{ $note->title }}</h5>
                                            <div class="d-flex flex-wrap gap-3 text-muted small mb-2">
                                                @if($note->faculty)
                                                <div><i class="fas fa-university me-1"></i> {{ $note->faculty->name }}</div>
                                                @endif
                                                @if($note->subject)
                                                <div><i class="fas fa-book me-1"></i> {{ $note->subject->subject_name }}</div>
                                                @endif
                                                <div><i class="fas fa-layer-group me-1"></i> {{ $note->semester }} Semester</div>
                                                <div><i class="fas fa-user me-1"></i> {{ $note->author }}</div>
                                                <div><i class="fas fa-calendar-alt me-1"></i> {{ $note->updated_at->format('M d, Y') }}</div>
                                            </div>
                                            
                                            <!-- Description with expand/collapse functionality -->
                                            @if($note->description)
                                            <div class="text-muted small mb-2">
                                                <div class="note-description collapsed" id="description-{{ $note->id }}">
                                                    <div class="description-preview">
                                                        {!! Str::limit(strip_tags($note->description), 100) !!}
                                                        @if(strlen(strip_tags($note->description)) > 100)
                                                        <span class="text-primary toggle-description" data-note-id="{{ $note->id }}">
                                                            Show more
                                                        </span>
                                                        @endif
                                                    </div>
                                                    <div class="description-full d-none">
                                                        {!! $note->description !!}
                                                        <span class="text-primary toggle-description" data-note-id="{{ $note->id }}">
                                                            Show less
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                            
                                            <!-- File metadata -->
                                            @if($note->document)
                                            <div class="file-info d-flex align-items-center gap-3 mt-2">
                                                <span class="badge bg-light text-dark">
                                                    <i class="fas fa-file-{{ $note->document_type == 'pdf' ? 'pdf' : 'alt' }} me-1 text-danger"></i>
                                                    {{ strtoupper(pathinfo($note->document, PATHINFO_EXTENSION)) }}
                                                </span>
                                                @if($note->downloads)
                                                <span class="text-muted small">
                                                    <i class="fas fa-download me-1"></i> {{ $note->downloads }} downloads
                                                </span>
                                                @endif
                                            </div>
                                            @endif
                                        </div>
                                        <div class="col-md-3 d-flex flex-column justify-content-between">
                                            <div class="buttons-container text-md-end mt-3 mt-md-0">
                
                                                @if($note->document)
                                                <div>
                                                    <a href="{{ Storage::url($note->document) }}" download class="btn btn-outline-primary btn-sm w-100">
                                                        <i class="fas fa-download me-1"></i> Download
                                                    </a>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            @endif
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-3">
                @foreach($ads as $ad)
                @if($ad->position == 'notes')
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-2">
                        <img src="{{ Storage::url($ad->image_url) }}" alt="Advertisement" class="img-fluid rounded">
                        @if($ad->url)
                        <a href="{{ $ad->url }}" target="_blank" class="stretched-link"></a>
                        @endif
                    </div>
                </div>
                @endif
                @endforeach
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .note-card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .note-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .toggle-description {
        cursor: pointer;
        text-decoration: underline;
    }
    .file-info {
        font-size: 0.85rem;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle show more/less for descriptions
        document.querySelectorAll('.toggle-description').forEach(button => {
            button.addEventListener('click', function() {
                const noteId = this.getAttribute('data-note-id');
                const descriptionContainer = document.getElementById('description-' + noteId);
                const previewElement = descriptionContainer.querySelector('.description-preview');
                const fullElement = descriptionContainer.querySelector('.description-full');
                
                if (descriptionContainer.classList.contains('collapsed')) {
                    previewElement.classList.add('d-none');
                    fullElement.classList.remove('d-none');
                    descriptionContainer.classList.remove('collapsed');
                } else {
                    previewElement.classList.remove('d-none');
                    fullElement.classList.add('d-none');
                    descriptionContainer.classList.add('collapsed');
                }
            });
        });
    });
</script>
@endpush
@endsection