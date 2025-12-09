@extends('frontend.layouts.app')

@section('content')
<div class="questionbank-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h2 class="h4 mb-3">Question Bank</h2>
                        <div class="text-muted mb-4">
                            Find and download question banks for all faculties and programs. Access previous year questions to prepare for your exams.
                        </div>

                        <!-- Question Bank List -->
                        <div class="questionbank-list">
                            @if($questionBanks->isEmpty())
                            <div class="alert alert-danger">
                                No question banks found. Please try a different filter.
                            </div>
                            @else
                                @foreach($questionBanks as $question)
                                <div class="card mb-3 question-card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-9">
                                                <h5 class="card-title">{{ $question->title }}</h5>
                                                <div class="d-flex flex-wrap gap-3 text-muted small mb-2">
                                                    @if($question->faculty)
                                                    <div><i class="fas fa-university me-1"></i> {{ $question->faculty->name }}</div>
                                                    @endif
                                                    @if($question->subject)
                                                    <div><i class="fas fa-book me-1"></i> {{ $question->subject->subject_name }}</div>
                                                    @endif
                                                    <div><i class="fas fa-layer-group me-1"></i> {{ $question->semester }} Semester</div>
                                                    <div><i class="fas fa-calendar-alt me-1"></i> {{ $question->updated_at->format('M d, Y') }}</div>
                                                    @if($question->year)
                                                    <div><i class="fas fa-clock me-1"></i> {{ $question->year }}</div>
                                                    @endif
                                                </div>
                                                
                                                <!-- Description with expand/collapse functionality -->
                                                @if($question->description)
                                                <div class="text-muted small mb-2">
                                                    <div class="question-description collapsed" id="description-{{ $question->id }}">
                                                        <div class="description-preview">
                                                            {!! Str::limit(strip_tags($question->description), 100) !!}
                                                            @if(strlen(strip_tags($question->description)) > 100)
                                                            <span class="text-primary toggle-description" data-question-id="{{ $question->id }}">
                                                                Show more
                                                            </span>
                                                            @endif
                                                        </div>
                                                        <div class="description-full d-none">
                                                            {!! $question->description !!}
                                                            <span class="text-primary toggle-description" data-question-id="{{ $question->id }}">
                                                                Show less
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endif
                                                
                                                <!-- File metadata -->
                                                @if($question->document)
                                                <div class="file-info d-flex align-items-center gap-3 mt-2">
                                                    <span class="badge bg-light text-dark">
                                                        <i class="fas fa-file-{{ pathinfo($question->document, PATHINFO_EXTENSION) == 'pdf' ? 'pdf' : 'alt' }} me-1 text-danger"></i>
                                                        {{ strtoupper(pathinfo($question->document, PATHINFO_EXTENSION)) }}
                                                    </span>
                                                    @if(isset($question->downloads))
                                                    <span class="text-muted small">
                                                        <i class="fas fa-download me-1"></i> {{ $question->downloads }} downloads
                                                    </span>
                                                    @endif
                                                    @if(isset($question->pages))
                                                    <span class="text-muted small">
                                                        <i class="fas fa-file-alt me-1"></i> {{ $question->pages }} pages
                                                    </span>
                                                    @endif
                                                </div>
                                                @endif
                                            </div>
                                            <div class="col-md-3 d-flex flex-column justify-content-between">
                                                <div class="buttons-container text-md-end mt-3 mt-md-0">
                                                    @if($question->document)
                                                    <div>
                                                        <a href="{{ Storage::url($question->document) }}" download class="btn btn-outline-primary btn-sm w-100">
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
                    @if($ad->position === 'questionbank')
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
    .question-card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .question-card:hover {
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
                const questionId = this.getAttribute('data-question-id');
                const descriptionContainer = document.getElementById('description-' + questionId);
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