@extends('frontend.layouts.app')

@section('content')
<div class="notes-details-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">

                        <div class="note-header mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <h2 class="h4">{{ $note->title }}</h2>
                            </div>
                            <div class="d-flex flex-wrap gap-3 text-muted small mb-3">
                                @if($note->faculty)
                                <div><i class="fas fa-university me-1"></i> {{ $note->faculty->name }}</div>
                                @endif
                                @if($note->subject)
                                <div><i class="fas fa-book me-1"></i> {{ $note->subject->subject_name }}</div>
                                @endif
                                <div><i class="fas fa-layer-group me-1"></i> {{ $note->semester }} Semester</div>
                                <div><i class="fas fa-user me-1"></i> {{ $note->author }}</div>
                            </div>
                        </div>

                        @if($note->description)
                        <div class="note-content mb-4">
                            <h5 class="h6 mb-3">Description</h5>
                            <div class="text-muted">{!! $note->description !!}</div>
                        </div>
                        @endif

                        <div class="note-download mt-4">
                            @if($note->document)
                            <a href="{{ Storage::url($note->document) }}" download class="btn btn-primary">
                                <i class="fas fa-download me-2"></i> Download Notes
                            </a>
                            @else
                            <div class="alert alert-warning">No document available for download</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                @foreach($ads as $ad)
                @if($ad->position == 'notes-sidebar')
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
@endsection