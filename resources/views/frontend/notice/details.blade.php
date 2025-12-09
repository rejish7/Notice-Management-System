@extends('frontend.layouts.app')

@section('content')
<div class="noticedetails-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <!-- Notice Type Badge -->
                        @if($notice->type === 'important' || $notice->type === 'featured')
                            <div class="mb-3">
                                <span class="badge bg-primary">{{ ucfirst($notice->type) }}</span>
                            </div>
                        @endif

                        <!-- Notice Title -->
                        <h1 class="h2 mb-3">{{ $notice->title }}</h1>
                        
                        <!-- Meta Information -->
                        <div class="d-flex flex-wrap gap-3 text-muted small mb-4">
                            @if($notice->notice_date)
                                <div><i class="fas fa-calendar-check me-1"></i> Notice Date: {{ $notice->notice_date->format('F j, Y') }}</div>
                            @endif
                            @if($notice->expiry_date)
                                <div><i class="fas fa-calendar-times me-1"></i> Expires: {{ $notice->expiry_date->format('F j, Y') }}</div>
                            @endif
                            @if($notice->updated_at->gt($notice->created_at))
                                <div><i class="fas fa-sync-alt me-1"></i> Updated: {{ $notice->updated_at->format('F j, Y') }}</div>
                            @endif
                            @if($notice->faculty)
                                <div><i class="fas fa-university me-1"></i> Faculty: {{ $notice->faculty->name }}</div>
                            @endif
                        </div>
                        
                        <!-- Notice Content -->
                        <div class="notice-content mb-4">
                            <div class="content-body">
                                @if($notice->content)
                                    {!! $notice->content !!}
                                @elseif($notice->description)
                                    {!! $notice->description !!}
                                @else
                                    <p class="text-muted">No content available for this notice.</p>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Attachments -->
                        @if($notice->file_path)
                        <div class="attachments mt-4 pt-4 border-top">
                            <h5 class="h6 mb-3"><i class="fas fa-paperclip me-2"></i>Attachments</h5>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-file-pdf text-danger me-2 fs-4"></i>
                                <div>
                                    <div>{{ basename($notice->file_path) }}</div>
                                    <a href="{{ asset('storage/' . $notice->file_path) }}" class="btn btn-sm btn-outline-primary mt-2" download>
                                        <i class="fas fa-download me-1"></i> Download File
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Navigation -->
                        <div class="mt-4 pt-4 border-top">
                            <a href="{{ route('notices.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Back to Notices
                            </a>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .notice-content {
        line-height: 1.7;
    }
    .notice-content img {
        max-width: 100%;
        height: auto;
        margin: 1rem 0;
    }
    .notice-content table {
        width: 100%;
        border-collapse: collapse;
        margin: 1rem 0;
    }
    .notice-content table, .notice-content th, .notice-content td {
        border: 1px solid #dee2e6;
        padding: 0.5rem;
    }
</style>
@endpush