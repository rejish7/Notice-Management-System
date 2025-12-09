@extends('backends.layouts.app')

@section('title', $notice->title)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0">Notice Details</h5>
                    <div>
                        <a href="{{ route('admin.notices.edit', $notice) }}" class="btn btn-primary btn-sm me-2">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="{{ route('admin.notices.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Back to Notices
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h2>{{ $notice->title }}</h2>
                            
                            <div class="d-flex gap-3 text-muted mb-3">
                                <div>
                                    <i class="bi bi-calendar"></i> 
                                    {{ $notice->notice_date->format('M d, Y') }}
                                </div>
                                @if($notice->faculty)
                                <div>
                                    <i class="bi bi-buildings"></i> 
                                    {{ $notice->faculty->name }}
                                </div>
                                @endif
                                <div>
                                    <i class="bi bi-tag"></i> 
                                    {{ $notice->type }}
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <h5>Content</h5>
                                <div class="p-3 bg-light rounded border">
                                    {!! $notice->content !!}
                                </div>
                            </div>
                            
                            @if($notice->attachment)
                            <div class="mt-4">
                                <h5>Attachments</h5>
                                <div class="p-3 bg-light rounded border">
                                    <a href="{{ Storage::url($notice->attachment) }}" target="_blank" class="btn btn-outline-primary">
                                        <i class="bi bi-file-earmark-arrow-down"></i>
                                        Download Attachment
                                    </a>
                                </div>
                            </div>
                            @endif
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="m-0">Notice Information</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table">
                                        <tr>
                                            <th>Status:</th>
                                            <td>
                                                @if($notice->status)
                                                    <span class="badge bg-success">Published</span>
                                                @else
                                                    <span class="badge bg-warning">Draft</span>
                                                @endif
                                            </td>
                                        </tr>
                                        
                                        <tr>
                                            <th>Slug:</th>
                                            <td><code>{{ $notice->slug }}</code></td>
                                        </tr>
                                        
                                        <tr>
                                            <th>Notice Date:</th>
                                            <td>{{ $notice->notice_date->format('M d, Y') }}</td>
                                        </tr>
                                        @if($notice->expiry_date)
                                        <tr>
                                            <th>Expires:</th>
                                            <td>{{ $notice->expiry_date->format('M d, Y') }}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <th>Created:</th>
                                            <td>{{ $notice->created_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Last Updated:</th>
                                            <td>{{ $notice->updated_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('admin.notices.destroy', $notice) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this notice?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Delete Notice
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection