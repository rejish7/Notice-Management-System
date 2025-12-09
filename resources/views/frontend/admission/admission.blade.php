@extends('frontend.layouts.app')

@section('content')
<div class="admission-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h2 class="h4 mb-3">Admission Details</h2>
                        <div class="text-muted mb-4">
                            Find and apply for admission opportunities across different faculties and programs.
                        </div>             
                         <!-- Admissions List -->
                        <div class="admissions-list">
                            @foreach($admissions as $admission)
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-md-8">
                                                <h5 class="card-title">{{ $admission->title }}</h5>
                                                <div class="d-flex flex-wrap gap-3 text-muted small mb-2">
                                                    @if($admission->faculty)
                                                        <div><i class="fas fa-university me-1"></i> {{ $admission->faculty->name }}</div>
                                                    @endif
                                                    <div><i class="fas fa-calendar me-1"></i> Start: {{ date('M d, Y', strtotime($admission->start_date)) }}</div>
                                                    @if($admission->end_date)
                                                        <div><i class="fas fa-calendar-check me-1"></i> End: {{ date('M d, Y', strtotime($admission->end_date)) }}</div>
                                                    @endif
                                                </div>
                                                @if($admission->application_fee)
                                                    <div class="text-muted small">Application Fee: Rs. {{ $admission->application_fee }}</div>
                                                @endif
                                            </div>
                                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                                <a href="{{ route('admission.details', $admission->id) }}" class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-info-circle me-1"></i> View Details
                                                </a>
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
                @foreach($ads->where('position', 'admission') as $ad)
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