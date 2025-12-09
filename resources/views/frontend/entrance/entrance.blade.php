@extends('frontend.layouts.app')

@section('content')
<div class="results-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h2 class="h4 mb-3">Entrance Exams</h2>
                        <div class="text-muted mb-4">
                            Find information about upcoming entrance examinations and application deadlines.
                        </div>

                        <!-- Entrance List -->
                        <div class="entrance-list">
                            @foreach($entrances as $entrance)
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-md-8">
                                                <h5 class="card-title">
                                                    <a href="{{ route('entrance.show', $entrance->id) }}" class="text-decoration-none text-dark">
                                                        {{ $entrance->title }}
                                                    </a>
                                                </h5>
                                                <div class="d-flex flex-wrap gap-3 text-muted small mb-2">
                                                    @if($entrance->faculty)
                                                        <div><i class="fas fa-university me-1"></i> {{ $entrance->faculty->name }}</div>
                                                    @endif
                                                    <div><i class="fas fa-calendar me-1"></i> Exam Date: {{ date('M d, Y', strtotime($entrance->exam_date)) }}</div>
                                                    <div><i class="fas fa-clock me-1"></i> Deadline: {{ date('M d, Y', strtotime($entrance->application_deadline)) }}</div>
                                                    @if($entrance->exam_fee)
                                                        <div><i class="fas fa-money-bill me-1"></i> Fee: Rs. {{ $entrance->exam_fee }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                                <a href="{{ route('entrance.details', $entrance->id) }}" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-eye me-1"></i> View Details
                                                </a>
                                                @if($entrance->attachment)
                                                    <a href="{{ Storage::url($entrance->attachment) }}" download class="btn btn-outline-primary btn-sm ms-1">
                                                        <i class="fas fa-download me-1"></i> Download
                                                    </a>
                                                @endif
                                                @if($entrance->website)
                                                    <a href="{{ $entrance->website }}" target="_blank" class="btn btn-outline-primary btn-sm ms-1">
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
                @foreach($ads->where('position', 'entrances') as $ad)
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