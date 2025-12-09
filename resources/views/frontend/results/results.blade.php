
@extends('frontend.layouts.app')

@section('content')
<div class="results-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h2 class="h4 mb-3">Exam Results</h2>
                        <div class="text-muted mb-4">
                            Find information about published examination results and announcements.
                        </div>

                        <!-- Filters -->
                        

                        <!-- Results List -->
                        <div class="results-list">
                            @foreach($results as $result)
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-md-8">
                                                <h5 class="card-title">
                                                    <a href="{{ route('results.show', $result->id) }}" class="text-decoration-none text-dark">
                                                        {{ $result->title }}
                                                    </a>
                                                </h5>
                                                <div class="d-flex flex-wrap gap-3 text-muted small mb-2">
                                                    @if($result->faculty)
                                                        <div><i class="fas fa-university me-1"></i> {{ $result->faculty->name }}</div>
                                                    @endif
                                                    <div><i class="fas fa-calendar me-1"></i> Published Date: {{ date('M d, Y', strtotime($result->published_date)) }}</div>
                                                    @if($result->exam_date)
                                                        <div><i class="fas fa-clock me-1"></i> Exam Date: {{ date('M d, Y', strtotime($result->exam_date)) }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                                <a href="{{ route('results.details', $result->id) }}" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-eye me-1"></i> View Details
                                                </a>
                                                @if($result->attachment)
                                                    <a href="{{ Storage::url($result->attachment) }}" download class="btn btn-outline-primary btn-sm ms-1">
                                                        <i class="fas fa-download me-1"></i> Download
                                                    </a>
                                                @endif
                                                @if($result->website)
                                                    <a href="{{ $result->website }}" target="_blank" class="btn btn-outline-primary btn-sm ms-1">
                                                        <i class="fas fa-external-link-alt me-1"></i> Website
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3">
                @foreach($ads->where('position', 'results') as $ad)
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-2">
                            <img src="{{ Storage::url($ad->image) }}" alt="Advertisement" class="img-fluid rounded">
                            @if($ad->url)
                                <a href="{{ $ad->url }}" target="_blank" class="stretched-link"></a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
