
@extends('frontend.layouts.app')

@section('content')
<div class="admission-details-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                    

                        <!-- Admission Header -->
                        <div class="admission-header mb-4">
                            <h1 class="h3 mb-3">{{ $admission->title }}</h1>
                            <div class="d-flex flex-wrap gap-4 text-muted mb-3">
                                @if($admission->faculty)
                                    <div><i class="fas fa-university me-2"></i> {{ $admission->faculty->name }}</div>
                                @endif
                                <div><i class="fas fa-calendar-alt me-2"></i> Start Date: {{ \Carbon\Carbon::parse($admission->start_date)->format('M d, Y') }}</div>
                                @if($admission->end_date)
                                    <div><i class="fas fa-calendar-check me-2"></i> End Date: {{ \Carbon\Carbon::parse($admission->end_date)->format('M d, Y') }}</div>
                                @endif
                                <div><i class="fas fa-clock me-2"></i> Last Updated: {{ $admission->updated_at->format('M d, Y') }}</div>
                            </div>
                            @if($admission->attachment)
                                <a href="{{ Storage::url($admission->attachment) }}" download class="btn btn-primary">
                                    <i class="fas fa-download me-2"></i> Download Notice
                                </a>
                            @endif
                        </div>

                        <!-- Admission Information -->
                        <div class="admission-info bg-light p-4 rounded mb-4">
                            <h4 class="mb-3">Admission Information</h4>
                            <div class="row">
                                @if($admission->application_fee)
                                <div class="col-md-6 mb-3">
                                    <h6 class="text-muted">Application Fee</h6>
                                    <p class="mb-0">NPR {{ number_format($admission->application_fee, 2) }}</p>
                                </div>
                                @endif
                                @if($admission->university)
                                <div class="col-md-6 mb-3">
                                    <h6 class="text-muted">University</h6>
                                    <p class="mb-0">{{ $admission->university }}</p>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="contact-info bg-white border rounded p-4 mb-4">
                            <h4 class="mb-3">Contact Information</h4>
                            <div class="row">
                                @if($admission->contact_email)
                                <div class="col-md-6 mb-3">
                                    <h6 class="text-muted">Email</h6>
                                    <p class="mb-0"><a href="mailto:{{ $admission->contact_email }}">{{ $admission->contact_email }}</a></p>
                                </div>
                                @endif
                                @if($admission->contact_phone)
                                <div class="col-md-6 mb-3">
                                    <h6 class="text-muted">Phone</h6>
                                    <p class="mb-0"><a href="tel:{{ $admission->contact_phone }}">{{ $admission->contact_phone }}</a></p>
                                </div>
                                @endif
                                @if($admission->website)
                                <div class="col-12">
                                    <h6 class="text-muted">Website</h6>
                                    <p class="mb-0"><a href="{{ $admission->website }}" target="_blank">{{ $admission->website }}</a></p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-3">
                <!-- Related Admissions -->
                

                <!-- Advertisements -->
                @foreach($ads as $ad)
                    @if($ad->position == 'admission')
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
