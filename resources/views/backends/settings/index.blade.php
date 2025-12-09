@extends('backends.layouts.app')

@section('title', 'Site Settings')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="m-0">Site Settings</h5>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('info'))
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            {{ session('info') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($settings)
                    <form action="{{ route('admin.settings.update', $settings->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">Basic Information</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label">Site Name</label>
                                            <input type="text" class="form-control" value="{{ $settings->site_name }}" readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Site Logo</label>
                                            <div>
                                                @if($settings->site_logo)
                                                    <img src="{{ Storage::url($settings->site_logo) }}" alt="Site Logo" class="img-fluid mb-2" style="max-height: 100px;">
                                                @else
                                                    <p class="text-muted">No Logo</p>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" class="form-control" value="{{ $settings->email }}" readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Phone</label>
                                            <input type="text" class="form-control" value="{{ $settings->phone }}" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">Additional Information</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label">Address</label>
                                            <textarea class="form-control" rows="3" readonly>{{ $settings->address }}</textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Social Media Links</label>
                                            <div class="input-group mb-2">
                                                <span class="input-group-text"><i class="bi bi-facebook"></i></span>
                                                <input type="text" class="form-control" value="{{ $settings->facebook }}" readonly>
                                            </div>
                                            <div class="input-group mb-2">
                                                <span class="input-group-text"><i class="bi bi-twitter"></i></span>
                                                <input type="text" class="form-control" value="{{ $settings->twitter }}" readonly>
                                            </div>
                                            <div class="input-group mb-2">
                                                <span class="input-group-text"><i class="bi bi-instagram"></i></span>
                                                <input type="text" class="form-control" value="{{ $settings->instagram }}" readonly>
                                            </div>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-linkedin"></i></span>
                                                <input type="text" class="form-control" value="{{ $settings->linkedin }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">System Settings</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Maintenance Mode</label>
                                    <div>
                                        @if($settings->maintenance_mode)
                                            <span class="badge bg-warning">Enabled</span>
                                        @else
                                            <span class="badge bg-success">Disabled</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Last Updated</label>
                                    <input type="text" class="form-control" value="{{ $settings->updated_at->format('M d, Y h:i A') }}" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <a href="{{ route('admin.settings.edit', $settings->id) }}" class="btn btn-primary">
                                <i class="bi bi-pencil"></i> Edit Settings
                            </a>
                        </div>
                    </form>
                    @else
                    <div class="text-center py-5">
                        <h4>No settings found</h4>
                        <p class="text-muted">Please add new settings to configure your website</p>
                        <a href="{{ route('admin.settings.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Add New Settings
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection