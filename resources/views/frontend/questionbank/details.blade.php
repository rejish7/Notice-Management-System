@extends('frontend.layouts.app')

@section('content')

<div id="questionBankResults" class="question-bank-details-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm mb-4">
                <div class="card-body" id="resultsContent">
                        <!-- Breadcrumb -->

                        <!-- Question Bank Header -->
                        <div class="question-bank-header mb-4">
                            <h1 class="h3 mb-3">{{ $questionBank->title }}</h1>
                            <div class="d-flex flex-wrap gap-4 text-muted mb-3">
                                @if($questionBank->faculty)
                                    <div><i class="fas fa-university me-2"></i> {{ $questionBank->faculty->name }}</div>
                                @endif
                                @if($questionBank->subject)
                                    <div><i class="fas fa-book me-2"></i> {{ $questionBank->subject->subject_name }}</div>
                                @endif
                                <div><i class="fas fa-graduation-cap me-2"></i> {{ $questionBank->university }}</div>
                                <div><i class="fas fa-calendar me-2"></i> {{ $questionBank->exam_year }}</div>
                                <div><i class="fas fa-clock me-2"></i> Semester {{ $questionBank->semester }}</div>
                                <div><i class="fas fa-file-alt me-2"></i> {{ $questionBank->exam_type }}</div>
                            </div>
                            @if($questionBank->document)
                                <a href="{{ $questionBank->document_url }}" download class="btn btn-primary">
                                    <i class="fas fa-download me-2"></i> Download Question Paper
                                </a>
                            @endif
                        </div>

                        <!-- Description -->
                        @if($questionBank->description)
                        <div class="question-description mb-4">
                            <h4 class="mb-3">Description</h4>
                            <div class="p-4 bg-white border rounded">
                                {!! ($questionBank->description) !!}
                            </div>
                        </div>
                        @endif

                        <!-- Document Preview -->
                        @if($questionBank->document)
                        <div class="document-preview mb-4">
                            <h4 class="mb-3">Document Preview</h4>
                            <div class="p-4 bg-white border rounded">
                                @if($questionBank->document_type === 'image')
                                    <img src="{{ $questionBank->document_url }}" alt="Question Paper" class="img-fluid">
                                @elseif($questionBank->document_type === 'pdf')
                                    <embed src="{{ $questionBank->document_url }}" type="application/pdf" width="100%" height="600px">
                                @else
                                    <p class="text-muted">Preview not available for this document type.</p>
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-3">
                <!-- Related Question Papers -->
                

                <!-- Advertisements -->
                @foreach($ads->where('position', 'questionbank') as $ad)
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-2">
                            <img src="{{ Storage::url($ad->image) }}" alt="Advertisement" class="img-fluid rounded">
                            @if($ad->url)
                                <a href="{{ $ad->url }}" target="_blank" class="stretched-link"></a>
                            @endif
                        </div>
                    </div>
                @endforeach            </div>
        </div>
    </div>
</div>
@endsection
