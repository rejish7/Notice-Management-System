@extends('frontend.layouts.app')

@section('content')
<div class="results-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h2 class="h4 mb-3">Notices & News</h2>
                        <div class="text-muted mb-4">
                            Stay updated with the latest notices and news from Tribhuvan University.
                        </div>

                        <!-- Notice List -->
                        <div class="notice-list">
                            @if($notices->isEmpty())
                                <div class="alert alert-info">
                                    No notices available at the moment.
                                </div>
                            @else
                                <h4 class="h5 mb-3">All Notices</h4>
                                
                                <!-- All Notices in Single Section -->
                                @foreach($notices as $notice)
                                    <div class="card mb-3 {{ ($notice->type === 'important' || $notice->type === 'featured') ? 'border-primary border-start border-4' : '' }}">
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col-md-8">
                                                    @if($notice->type === 'important' || $notice->type === 'featured')
                                                        <span class="badge bg-primary mb-2">Featured</span>
                                                    @endif
                                                    <h5 class="card-title">
                                                        <a href="{{ route('notices.show', $notice) }}" class="text-decoration-none text-dark">
                                                            {{ $notice->title }}
                                                        </a>
                                                    </h5>
                                                    <div class="d-flex flex-wrap gap-3 text-muted small mb-2">
                                                        <div><i class="fas fa-calendar me-1"></i> Posted: {{ $notice->created_at->format('M d, Y') }}</div>
                                                    </div>
                                                    <p class="card-text">{!! Str::limit(($notice->description ?? $notice->content), 200) !!}</p>
                                                </div>
                                                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                                    <a href="{{ route('notices.show', $notice) }}" class="btn btn-primary btn-sm">
                                                        <i class="fas fa-eye me-1"></i> View Details
                                                    </a>
                                                    @if($notice->file_path)
                                                        <a href="{{ asset('storage/' . $notice->file_path) }}" class="btn btn-outline-primary btn-sm ms-1" target="_blank">
                                                            <i class="fas fa-download me-1"></i> Download
                                                        </a>
                                                    @endif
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
                    @if($ad->position === 'notice')
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-body p-2">
                                <img src="{{ $ad->image_url }}" alt="Advertisement" class="img-fluid rounded">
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