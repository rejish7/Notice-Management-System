
@extends('frontend.layouts.app')

@section('content')
<div class="entrance-details-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <!-- Breadcrumb -->

                        <!-- Entrance Header -->
                        <div class="entrance-header mb-4">
                            <h1 class="h3 mb-3">{{ $entrance->title }}</h1>
                            <div class="d-flex flex-wrap gap-4 text-muted mb-3">
                                @if($entrance->faculty)
                                    <div><i class="fas fa-university me-2"></i> {{ $entrance->faculty->name }}</div>
                                @endif
                                <div><i class="fas fa-building me-2"></i> {{ $entrance->institution }}</div>
                                <div><i class="fas fa-calendar me-2"></i> Exam Date: {{ \Carbon\Carbon::parse($entrance->exam_date)->format('M d, Y') }}</div>
                                <div><i class="fas fa-clock me-2"></i> Application Deadline: {{ \Carbon\Carbon::parse($entrance->application_deadline)->format('M d, Y') }}</div>
                            </div>
                            @if($entrance->attachment)
                                <a href="{{ Storage::url($entrance->attachment) }}" download class="btn btn-primary">
                                    <i class="fas fa-download me-2"></i> Download Details
                                </a>
                            @endif
                        </div>

                        <!-- Entrance Information -->
                        <div class="entrance-info bg-light p-4 rounded mb-4">
                            <h4 class="mb-3">Entrance Information</h4>
                            <div class="row">
                                @if($entrance->exam_fee)
                                <div class="col-md-6 mb-3">
                                    <h6 class="text-muted">Exam Fee</h6>
                                    <p class="mb-0">NPR {{ number_format($entrance->exam_fee, 2) }}</p>
                                </div>
                                @endif
                                @if($entrance->website)
                                <div class="col-md-6 mb-3">
                                    <h6 class="text-muted">Official Website</h6>
                                    <p class="mb-0"><a href="{{ $entrance->website }}" target="_blank">Visit Website</a></p>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Important Dates -->
                        <div class="important-dates mb-4">
                            <h4 class="mb-3">Important Dates</h4>
                            <div class="p-4 bg-white border rounded">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <h6 class="text-muted">Application Deadline</h6>
                                        <p class="mb-0">{{ \Carbon\Carbon::parse($entrance->application_deadline)->format('F d, Y') }}</p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <h6 class="text-muted">Exam Date</h6>
                                        <p class="mb-0">{{ \Carbon\Carbon::parse($entrance->exam_date)->format('F d, Y') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-3">
                <!-- Related Entrances -->

                <!-- Advertisements -->
                @foreach($ads as $ad)
                    @if($ad->position === 'entrances')
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-body p-2">
                                <img src="{{ Storage::url($ad->image) }}" alt="Advertisement" class="img-fluid rounded">
                                @if($ad->url)
                                    <a href="{{ $ad->url }}" target="_blank" class="stretched-link"></a>
                                @endif
                            </div>
                        </div>
                    @endif
                @endforeach            </div>
        </div>
    </div>
</div>
@endsection
